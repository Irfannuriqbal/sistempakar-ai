<?php

namespace App\Http\Controllers;

use App\Models\ChatbotDiagnosis;
use App\Services\ChatbotDiagnosisService;
use App\Services\ClarificationService;
use App\Services\GejalaNlpService;
use App\Services\GeminiService;
use App\Services\KnowledgeNlpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserChatbotController extends Controller
{
    public function __construct(
        private readonly GeminiService $gemini,
        private readonly GejalaNlpService $gejalaNlp,
        private readonly ChatbotDiagnosisService $chatbotDiagnosis,
        private readonly ClarificationService $clarificationService,
        private readonly KnowledgeNlpService $knowledgeNlp
    )
    {
    }

    /**
     * DEBUG sementara: tampilkan daftar model Gemini yang tersedia untuk API key.
     */
    public function models(): JsonResponse
    {
        return response()->json($this->gemini->listModels());
    }

    public function testGemini(): JsonResponse
    {
        try {
            $response = $this->gemini->sendPrompt('Balas hanya kata: BERHASIL');
            $body = $response->body();
            $connected = $response->successful() && str_contains($body, 'BERHASIL');

            return response()->json([
                'status' => 200,
                'connected' => $connected,
                'message' => $connected ? 'Gemini API terhubung.' : 'Gemini API merespons, namun hasil tidak valid.',
                'gemini_body' => $body,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'connected' => false,
                'message' => 'Tes Gemini gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function riwayat(): \Illuminate\View\View
    {
        $chatbotDiagnoses = auth()->user()
            ->chatbotDiagnoses()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.chatbot-riwayat', compact('chatbotDiagnoses'));
    }

    /**
     * Ambil input chat user dan extract gejala menggunakan Gemini.
     *
     * Request: { "message": "..." }
     * Response: JSON (clean) untuk frontend chatbot:
     * - gejala: array string (label gejala yang cocok di DB)
     * - diagnosis: null atau object berisi nama kerusakan + solusi
     *
     * Catatan (untuk presentasi):
     * Endpoint ini TIDAK merombak sistem manual.
     * Ia hanya memanfaatkan service yang sudah ada (BackwardChainingService)
     * dengan mengubah input NLP menjadi format input lama.
     */
    public function extractGejala(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // 1) NLP: ekstrak keyword gejala dari chat user (Gemini / fallback lokal)
        $nlp = $this->gemini->extractGejalaResult($validated['message']);

        // 2) Mapping (FINAL): bahasa alami -> kode gejala sistem pakar (gejalas.deskripsi)
        //    - Jika Gemini berhasil: gunakan output Gemini
        //    - Jika Gemini gagal: synonym mapping lokal otomatis
        $matched = $this->gejalaNlp->resolveGejalas(
            $validated['message'],
            $nlp['gejala'],
            $nlp['message']
        );

        $gejalaLabels = $matched
            ->map(fn ($g) => $this->chatbotDiagnosis->formatGejalaLabel($g))
            ->values()
            ->toArray();

        // Jika tidak ada gejala spesifik, coba tampilkan pertanyaan lanjutan.
        if ($matched->isEmpty()) {
            $clarification = $this->knowledgeNlp->suggestClarification($validated['message'])
                ?? $this->clarificationService->suggestClarification($validated['message']);

            if ($clarification !== null) {
                return response()->json([
                    'status' => 200,
                    'needs_clarification' => true,
                    'message' => $clarification['message'],
                    'options' => $clarification['options'],
                    'gejala' => [],
                    'diagnosis' => null,
                    'clarification' => $clarification,
                    'nlp_message' => $nlp['message'],
                    'nlp_source' => $nlp['source'] ?? 'local',
                ]);
            }
        }

        // 3) Diagnosa: backward chaining tetap memakai service lama
        $diagnosa = $this->chatbotDiagnosis->diagnoseFromGejalas($matched);

        $analisis = $diagnosa['analisis'];
        $kerusakan = $analisis['kerusakan'] ?? null;

        // 3) Response clean untuk frontend chatbot
        if (! $kerusakan) {
            $possibleDiagnoses = $this->chatbotDiagnosis->getCandidateDiagnoses($matched);
            $message = empty($gejalaLabels)
                ? 'Saya belum menemukan gejala yang jelas. Coba tulis keluhan lebih spesifik.'
                : 'Gejala berhasil dikenali, berikut kemungkinan kerusakan dari knowledge base.';

            return response()->json([
                'status' => 200,
                'message' => $message,
                'gejala' => $gejalaLabels,
                'diagnosis' => null,
                'possible_diagnoses' => $possibleDiagnoses,
                'nlp_message' => $nlp['message'],
                'nlp_source' => $nlp['source'] ?? 'local',
            ]);
        }

        $solusi = $this->chatbotDiagnosis->parseSolusi($kerusakan);
        $penjelasan = $this->chatbotDiagnosis->getKerusakanExplanation($kerusakan);
        $hardwareExplanation = $this->knowledgeNlp->getHardwareExplanation((string) ($kerusakan->nama ?? ''));

        $matchedGejalas = isset($analisis['matched_gejalas']) && is_array($analisis['matched_gejalas'])
            ? $analisis['matched_gejalas']
            : [];

        $hasCameraGejala = false;
        foreach ($matchedGejalas as $gejala) {
            $deskripsi = is_object($gejala) ? ($gejala->deskripsi ?? '') : ($gejala['deskripsi'] ?? '');
            if ($deskripsi === 'kamera_tidak_terdeteksi') {
                $hasCameraGejala = true;
                break;
            }
        }

        $confidenceLabel = null;
        if (is_object($analisis['rule']) && ($analisis['rule']->operator ?? null) === 'OR') {
            $matchPercentage = (float) ($analisis['match_percentage'] ?? 0);
            if ($matchPercentage > 0 && $matchPercentage < 60) {
                if (($kerusakan->nama ?? '') === 'Kerusakan Kamera / Webcam' && $hasCameraGejala) {
                    $confidenceLabel = 'Gejala utama berhasil dikenali';
                } else {
                    $confidenceLabel = 'Gejala utama terdeteksi';
                }
            }
        }

        $matchedGejalaReferences = array_map(function ($gejala) {
            if (! is_object($gejala) && ! is_array($gejala)) {
                return null;
            }

            $kode = is_object($gejala) ? ($gejala->kode ?? '') : ($gejala['kode'] ?? '');
            $deskripsi = is_object($gejala) ? ($gejala->deskripsi ?? '') : ($gejala['deskripsi'] ?? '');
            if ($kode === '' && $deskripsi === '') {
                return null;
            }

            return trim(sprintf('%s - %s', $kode, $deskripsi));
        }, $matchedGejalas);

        $matchedGejalaReferences = array_values(array_filter($matchedGejalaReferences, fn ($x) => $x !== null && $x !== ''));

        // Simpan riwayat diagnosis chatbot jika hasil diagnosa berhasil ditemukan.
        ChatbotDiagnosis::create([
            'user_id' => auth()->id(),
            'keluhan_asli' => $validated['message'],
            'gejala_terdeteksi' => $matchedGejalaReferences ?: $gejalaLabels,
            'nama_diagnosa' => (string) ($kerusakan->nama ?? ''),
            'tingkat_kecocokan' => (float) ($analisis['match_percentage'] ?? 0),
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Diagnosis berhasil',
            'gejala' => $gejalaLabels,
            'diagnosis' => [
                'nama' => (string) ($kerusakan->nama ?? ''),
                'tingkat_kecocokan' => (float) ($analisis['match_percentage'] ?? 0),
                'confidence_label' => $confidenceLabel,
                'tingkat_kecocokan_label' => $confidenceLabel,
                'solusi' => $solusi,
                'penjelasan' => $penjelasan,
                'saran' => $analisis['match_reason'] ?? null,
                'rule_kode' => is_object($analisis['rule']) ? ($analisis['rule']->kode ?? null) : null,
                'rule_operator' => is_object($analisis['rule']) ? ($analisis['rule']->operator ?? null) : null,
                'gejala_terkuat' => $matchedGejalaReferences,
                'gejala_cocok' => (int) ($analisis['matched_count'] ?? 0),
                'total_gejala' => (int) ($analisis['total_gejala'] ?? 0),
                'hardware_explanations' => $hardwareExplanation,
            ],
            // Dipakai UI untuk menampilkan status kecil (AI sukses / fallback lokal)
            'nlp_message' => $nlp['message'],
            'nlp_source' => $nlp['source'] ?? 'local',
        ]);
    }
}
