<?php

/**
 * TEST SCRIPT: NLP & Diagnosis System Validation
 * 
 * Usage:
 * php artisan tinker < tests/manual_test_nlp_diagnosis.php
 * 
 * atau
 * 
 * php tests/manual_test_nlp_diagnosis.php
 */

use App\Services\GeminiService;
use App\Services\GejalaNlpService;
use App\Services\BackwardChainingService;
use App\Models\Gejala;
use App\Models\Rule;
use Illuminate\Support\Facades\Log;

class TestNlpDiagnosis
{
    private GeminiService $gemini;
    private GejalaNlpService $gejalaNlp;
    private BackwardChainingService $backwardChaining;

    public function __construct()
    {
        $this->gemini = app(GeminiService::class);
        $this->gejalaNlp = app(GejalaNlpService::class);
        $this->backwardChaining = app(BackwardChainingService::class);
    }

    public function run()
    {
        echo "\n";
        echo "═══════════════════════════════════════════════════════════════\n";
        echo "  NLP & DIAGNOSIS SYSTEM - COMPREHENSIVE TEST SUITE\n";
        echo "═══════════════════════════════════════════════════════════════\n\n";

        $this->testDatabaseSetup();
        $this->testGeminiConnection();
        $this->testLocalFallback();
        $this->testNlpExtraction();
        $this->testDiagnosis();
        $this->generateReport();
    }

    private function testDatabaseSetup()
    {
        echo "\n[1] DATABASE SETUP VERIFICATION\n";
        echo "─────────────────────────────────────────────────────────────\n";

        $gejalaCount = Gejala::count();
        $ruleCount = Rule::count();

        echo "✓ Gejala Count: $gejalaCount\n";
        echo "✓ Rule Count: $ruleCount\n";

        if ($gejalaCount < 10) {
            echo "⚠️  WARNING: Gejala count < 10, database might not be seeded properly\n";
        }

        if ($ruleCount < 5) {
            echo "⚠️  WARNING: Rule count < 5, database might not have enough rules\n";
        }

        // Sample gejala
        $sampleGejala = Gejala::limit(5)->get();
        echo "\nSample Gejala:\n";
        foreach ($sampleGejala as $g) {
            echo "  • {$g->deskripsi} (Kode: {$g->kode})\n";
        }
    }

    private function testGeminiConnection()
    {
        echo "\n[2] GEMINI CONNECTION TEST\n";
        echo "─────────────────────────────────────────────────────────────\n";

        $apiKey = (string) env('GEMINI_API_KEY', '');

        if ($apiKey === '') {
            echo "⚠️  GEMINI_API_KEY not configured in .env\n";
            echo "→ System will use LOCAL FALLBACK only\n";
            echo "→ This is OK for testing\n";
            return;
        }

        echo "ℹ️  API Key detected. Testing connection...\n";

        try {
            $response = $this->gemini->sendPrompt('Balas hanya kata: BERHASIL');
            $body = trim($response->body());
            $connected = $response->successful() && str_contains($body, 'BERHASIL');

            if ($connected) {
                echo "✅ Gemini API: CONNECTED\n";
            } else {
                echo "❌ Gemini API: FAILED\n";
                echo "   Response: $body\n";
            }
        } catch (\Throwable $e) {
            echo "❌ Gemini API: ERROR\n";
            echo "   Message: {$e->getMessage()}\n";
        }
    }

    private function testLocalFallback()
    {
        echo "\n[3] LOCAL FALLBACK TEST (Keyword Matching)\n";
        echo "─────────────────────────────────────────────────────────────\n";

        $testCases = [
            'laptop panas' => ['cepat_panas'],
            'speaker tidak bunyi' => ['audio_hilang'],
            'keyboard rusak' => ['tombol_tidak_respon'],
            'wifi hilang' => ['wifi_tidak_terdeteksi'],
            'mic tidak terdeteksi' => ['mikrofon_tidak_terdeteksi'],
        ];

        foreach ($testCases as $input => $expectedGejala) {
            $result = $this->gemini->extractGejalaResult($input);
            $source = $result['source'] ?? 'unknown';
            $foundGejala = $result['gejala'];

            $allFound = count(array_intersect($foundGejala, $expectedGejala)) > 0;

            $status = $allFound ? '✅' : '⚠️ ';
            echo "$status \"$input\"\n";
            echo "   Source: $source | Found: " . implode(', ', $foundGejala) . "\n";
        }
    }

    private function testNlpExtraction()
    {
        echo "\n[4] NLP EXTRACTION TEST\n";
        echo "─────────────────────────────────────────────────────────────\n";

        $testCases = [
            [
                'input' => 'Laptopku panas banget, kipas berisik, sering mati saat gaming',
                'expectedCount' => 3,
                'description' => 'Multiple symptoms (Thermal issue)',
            ],
            [
                'input' => 'Layar gelap, tidak ada tampilan',
                'expectedCount' => 1,
                'description' => 'Display issue',
            ],
            [
                'input' => 'Tidak bisa booting, stuck di logo windows',
                'expectedCount' => 2,
                'description' => 'Boot issue',
            ],
            [
                'input' => 'Laptop rusak',
                'expectedCount' => 0,
                'description' => 'Vague complaint (should trigger clarification)',
            ],
        ];

        $passCount = 0;
        $totalCount = count($testCases);

        foreach ($testCases as $testCase) {
            $input = $testCase['input'];
            $expected = $testCase['expectedCount'];
            $desc = $testCase['description'];

            $result = $this->gemini->extractGejalaResult($input);
            $found = count($result['gejala']);
            $source = $result['source'] ?? 'unknown';

            $pass = ($expected === 0 && $found === 0) || ($expected > 0 && $found > 0);
            $status = $pass ? '✅' : '⚠️ ';
            $passCount += $pass ? 1 : 0;

            echo "$status $desc\n";
            echo "   Input: \"$input\"\n";
            echo "   Expected: $expected gejala | Found: $found gejala\n";
            echo "   Source: $source\n";
            echo "   Gejala: " . (empty($result['gejala']) ? 'None' : implode(', ', $result['gejala'])) . "\n";
        }

        echo "\nNLP Extraction Score: $passCount/$totalCount (" . round(($passCount / $totalCount) * 100, 1) . "%)\n";
    }

    private function testDiagnosis()
    {
        echo "\n[5] DIAGNOSIS ENGINE TEST\n";
        echo "─────────────────────────────────────────────────────────────\n";

        $testCases = [
            [
                'input' => 'Laptop panas dan kipas berisik',
                'expectedKerusakan' => 'Pendingin',
                'description' => 'Thermal/Cooling issue',
            ],
            [
                'input' => 'Layar saya gelap total',
                'expectedKerusakan' => 'Layar',
                'description' => 'Display issue',
            ],
            [
                'input' => 'Tidak ada suara sama sekali',
                'expectedKerusakan' => 'Audio',
                'description' => 'Audio issue',
            ],
        ];

        $diagnosisPass = 0;
        $diagnosisTotal = count($testCases);

        foreach ($testCases as $testCase) {
            $input = $testCase['input'];
            $expectedKerusakan = $testCase['expectedKerusakan'];
            $desc = $testCase['description'];

            echo "\n$desc\n";
            echo "Input: \"$input\"\n";

            $result = $this->gemini->extractGejalaResult($input);
            $foundGejalaList = $result['gejala'];

            if (empty($foundGejalaList)) {
                echo "⚠️  No symptoms detected\n";
                continue;
            }

            // Map gejala codes to database IDs
            $gejalas = Gejala::whereIn('deskripsi', $foundGejalaList)
                ->get()
                ->pluck('id');

            if ($gejalas->isEmpty()) {
                echo "⚠️  No matching gejala in database\n";
                continue;
            }

            // Run backward chaining
            $diagnosis = $this->backwardChaining->diagnose($gejalas);

            if ($diagnosis) {
                $kerusakan = $diagnosis['kerusakan']->nama ?? 'Unknown';
                $confidence = $diagnosis['match_percentage'] ?? 0;
                $matchCount = $diagnosis['matched_count'] ?? 0;
                $totalGejala = $diagnosis['total_gejala'] ?? 0;

                echo "✅ Diagnosis: $kerusakan\n";
                echo "   Confidence: {$confidence}%\n";
                echo "   Match: $matchCount/$totalGejala gejala\n";

                $pass = str_contains($kerusakan, $expectedKerusakan);
                $diagnosisPass += $pass ? 1 : 0;
            } else {
                echo "⚠️  No diagnosis found\n";
            }
        }

        echo "\nDiagnosis Accuracy Score: $diagnosisPass/$diagnosisTotal (" . round(($diagnosisPass / $diagnosisTotal) * 100, 1) . "%)\n";
    }

    private function generateReport()
    {
        echo "\n\n";
        echo "═══════════════════════════════════════════════════════════════\n";
        echo "  TEST SUMMARY & RECOMMENDATIONS\n";
        echo "═══════════════════════════════════════════════════════════════\n\n";

        $gejalaCount = Gejala::count();
        $ruleCount = Rule::count();

        echo "DATABASE STATISTICS:\n";
        echo "  • Total Gejala (Symptoms): $gejalaCount\n";
        echo "  • Total Rules (Diagnosis Rules): $ruleCount\n";

        echo "\nLOGGING INFORMATION:\n";
        echo "  • Check logs: storage/logs/laravel.log\n";
        echo "  • Search for:\n";
        echo "    - 'Gemini request start'\n";
        echo "    - 'Gemini request completed'\n";
        echo "    - 'LOCAL_FALLBACK_USED'\n";

        echo "\nNEXT STEPS:\n";
        echo "  1. ✅ Run this test to validate system setup\n";
        echo "  2. ✅ Test chatbot manually: http://localhost:8000/user/chatbot\n";
        echo "  3. ✅ Check logs for NLP activity\n";
        echo "  4. ✅ Test admin panel: http://localhost:8000/admin/dashboard\n";
        echo "  5. ✅ Create test cases and document results\n";

        echo "\nFOR PRODUCTION:\n";
        echo "  • Ensure GEMINI_API_KEY is configured\n";
        echo "  • Monitor API usage and rate limits\n";
        echo "  • Regularly update knowledge base (gejala/rules)\n";
        echo "  • Review diagnosis accuracy and user feedback\n";

        echo "\n═══════════════════════════════════════════════════════════════\n\n";
    }
}

// Run test
(new TestNlpDiagnosis())->run();
