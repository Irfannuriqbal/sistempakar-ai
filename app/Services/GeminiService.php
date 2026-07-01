<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class GeminiService
{
    private const MODEL = 'gemini-2.0-flash-lite';

    /**
     * Fallback NLP lokal (keyword matching) jika Gemini gagal / rate limited.
     *
     * Prinsip:
     * - Fallback hanya melakukan pemahaman bahasa manusia (NLP sederhana)
     * - Output HARUS berupa kode gejala knowledge base (kolom `gejalas.deskripsi`)
     * - Diagnosis tetap dilakukan oleh BackwardChainingService
     *
     * Format: keyword/frasa (bahasa sehari-hari) => kode gejala sistem pakar
     */
    private const FALLBACK_KEYWORD_MAP = [
        // =====================
        // PENDINGIN
        // =====================
        'panas' => 'cepat_panas',
        'cepat panas' => 'cepat_panas',
        'overheat' => 'cepat_panas',
        'suhu tinggi' => 'cepat_panas',
        'laptop panas' => 'cepat_panas',

        'kipas berisik' => 'kipas_berisik',
        'kipas keras' => 'kipas_berisik',
        'fan bunyi' => 'kipas_berisik',
        'kipas bunyi' => 'kipas_berisik',

        'mati saat beban berat' => 'mati_saat_beban_berat',
        'restart saat beban berat' => 'mati_saat_beban_berat',
        'mati saat gaming' => 'mati_saat_beban_berat',
        'restart saat gaming' => 'mati_saat_beban_berat',

        // =====================
        // BOOT & SISTEM
        // =====================
        'blue screen' => 'bluescreen',
        'bsod' => 'bluescreen',
        'layar biru' => 'bluescreen',
        'bluescreen' => 'bluescreen',
        'windows bluescreen' => 'bluescreen',
        'bsod muncul' => 'bluescreen',

        'restart sendiri' => 'restart_sendiri',
        'reboot sendiri' => 'restart_sendiri',
        'restart tiba tiba' => 'restart_sendiri',
        'restart sendiri terus' => 'restart_sendiri',
        'terus restart' => 'restart_sendiri',
        'selalu restart' => 'restart_sendiri',

        'lemot' => 'laptop_lambat',
        'lambat' => 'laptop_lambat',
        'laptop lambat' => 'laptop_lambat',
        'lag' => 'laptop_lambat',
        'ngelag' => 'laptop_lambat',
        'loading lama' => 'laptop_lambat',
        'laptop berat' => 'laptop_lambat',
        'laptop lemot' => 'laptop_lambat',
        'komputer lambat' => 'laptop_lambat',

        'freeze' => 'freeze',
        'hang' => 'freeze',
        'macet' => 'freeze',
        'not responding' => 'freeze',
        'tidak merespon' => 'freeze',
        'ngehang' => 'freeze',
        'stuck' => 'freeze',

        'tidak bisa booting' => 'tidak_bisa_booting',
        'gagal boot' => 'tidak_bisa_booting',
        'tidak masuk windows' => 'tidak_bisa_booting',
        'stuck di logo' => 'tidak_bisa_booting',
        'boot loop' => 'boot_loop',
        'terus booting' => 'boot_loop',
        'loop boot' => 'boot_loop',
        'restart terus' => 'boot_loop',

        'os gagal load' => 'os_gagal_load',
        'windows gagal load' => 'os_gagal_load',
        'sistem operasi gagal' => 'os_gagal_load',
        'gagal load' => 'os_gagal_load',

        'bunyi beep' => 'bunyi_beep',
        'beep' => 'bunyi_beep',

        'blank setelah boot' => 'blank_setelah_boot',
        'layar hitam setelah masuk windows' => 'blank_setelah_boot',
        'blank setelah masuk windows' => 'blank_setelah_boot',
        'setelah boot blank' => 'blank_setelah_boot',

        // =====================
        // DAYA & BATERAI
        // =====================
        'tidak ngecas' => 'tidak_ngecas',
        'tidak mengisi daya' => 'tidak_ngecas',
        'tidak bisa dicas' => 'tidak_ngecas',
        'charger tidak masuk' => 'tidak_ngecas',
        'charger nggak ngecas' => 'tidak_ngecas',

        'baterai boros' => 'baterai_cepat_habis',
        'baterai cepat habis' => 'baterai_cepat_habis',
        'baterai drop' => 'baterai_cepat_habis',
        'baterai lemah' => 'baterai_cepat_habis',
        'baterai tidak awet' => 'baterai_cepat_habis',

        'mati sendiri' => 'mati_tiba_tiba_saat_baterai_ada',
        'shutdown sendiri' => 'mati_tiba_tiba_saat_baterai_ada',
        'mati tiba tiba' => 'mati_tiba_tiba_saat_baterai_ada',
        'mati mendadak' => 'mati_tiba_tiba_saat_baterai_ada',
        'mati mendadak padahal baterai ada' => 'mati_tiba_tiba_saat_baterai_ada',

        'tidak nyala' => 'tidak_menyala',
        'laptop tidak nyala' => 'tidak_menyala',
        'mati total' => 'tidak_menyala',
        'power tidak hidup' => 'tidak_menyala',

        'tidak ada respon power' => 'tidak_ada_respon',
        'tombol power tidak respon' => 'tidak_ada_respon',
        'power tidak respon' => 'tidak_ada_respon',
        'tidak ada respon' => 'tidak_ada_respon',
        'tidak ada respons' => 'tidak_ada_respon',
        'tidak respons' => 'tidak_ada_respon',

        'charger longgar' => 'charger_longgar',
        'konektor charger longgar' => 'charger_longgar',
        'charger harus digoyang' => 'charger_longgar',
        'colokan charger longgar' => 'charger_longgar',

        'charger tidak terdeteksi' => 'charger_tidak_terdeteksi',
        'adapter tidak terdeteksi' => 'charger_tidak_terdeteksi',
        'charger rusak' => 'charger_tidak_terdeteksi',
        'charger tidak bekerja' => 'charger_tidak_terdeteksi',
        'charger tidak dikenali' => 'charger_tidak_terdeteksi',

        'baterai kembung' => 'baterai_kembung',
        'baterai menggembung' => 'baterai_kembung',
        'batre kembung' => 'baterai_kembung',
        'baterai mengembung' => 'baterai_kembung',
        'casing ngangkat' => 'baterai_kembung',
        'bagian bawah mengembang' => 'baterai_kembung',

        'charging naik turun' => 'status_charging_naik_turun',
        'cas putus nyambung' => 'status_charging_naik_turun',
        'charging putus nyambung' => 'status_charging_naik_turun',
        'indikator charging naik turun' => 'status_charging_naik_turun',
        'status charging naik turun' => 'status_charging_naik_turun',
        'charge naik turun' => 'status_charging_naik_turun',

        'mati saat charger dicabut' => 'mati_saat_charger_dicabut',
        'mati kalau charger dicabut' => 'mati_saat_charger_dicabut',
        'langsung mati saat charger dicabut' => 'mati_saat_charger_dicabut',

        'lampu power mati' => 'power_led_mati',
        'led power mati' => 'power_led_mati',
        'indikator power tidak nyala' => 'power_led_mati',
        'lampu indikator tidak menyala' => 'power_led_mati',

        'kipas berputar lalu mati' => 'kipas_berputar_lalu_mati',
        'fan nyala sebentar lalu mati' => 'kipas_berputar_lalu_mati',

        // =====================
        // LAYAR
        // =====================
        'layar hitam' => 'layar_gelap',
        'black screen' => 'layar_gelap',
        'layar blank' => 'layar_gelap',
        'blank screen' => 'layar_gelap',
        'layar mati' => 'layar_gelap',
        'layar tidak menyala' => 'layar_gelap',
        'layar tidak nyala' => 'layar_gelap',
        'tampilan hilang' => 'layar_gelap',
        'layar gelap' => 'layar_gelap',

        'layar redup' => 'backlight_mati',
        'layar pudar' => 'backlight_mati',
        'backlight mati' => 'backlight_mati',
        'lampu layar mati' => 'backlight_mati',
        'backlight tidak nyala' => 'backlight_mati',
        'layar tidak terang' => 'backlight_mati',

        'layar bergaris' => 'garis_layar',
        'garis di layar' => 'garis_layar',
        'garis muncul di layar' => 'garis_layar',
        'layar ada garis' => 'garis_layar',
        'layar muncul garis' => 'garis_layar',
        'garis horizontal' => 'garis_layar',
        'garis vertikal' => 'garis_layar',
        'garis pada layar' => 'garis_layar',

        'gambar samar' => 'gambar_samar',
        'tampilan samar' => 'gambar_samar',
        'gambar tidak jelas' => 'gambar_samar',
        'tampilan tidak jelas' => 'gambar_samar',

        'layar berkedip' => 'layar_berkedip',
        'flicker' => 'layar_berkedip',
        'layar kelap kelip' => 'layar_berkedip',
        'layar kedip' => 'layar_berkedip',
        'layar berkedip sendiri' => 'layar_berkedip',

        'layar hilang timbul' => 'layar_hilang_timbul',
        'kadang muncul kadang hilang' => 'layar_hilang_timbul',
        'layar sering hilang' => 'layar_hilang_timbul',

        'tekan bezel' => 'tekan_bezel_memengaruhi_tampilan',
        'bezel layar' => 'tekan_bezel_memengaruhi_tampilan',
        'layar berubah saat digerakkan' => 'lcd_berubah_saat_engsel_digerak',
        'engsel digerak layar berubah' => 'lcd_berubah_saat_engsel_digerak',
        'monitor eksternal normal' => 'monitor_eksternal_normal',
        'hdmi normal' => 'monitor_eksternal_normal',

        // =====================
        // GRAFIS
        // =====================
        'artefak' => 'artefak_layar',
        'artefak layar' => 'artefak_layar',
        'tampilan pecah' => 'artefak_layar',

        'gambar pecah saat game' => 'gambar_pecah_saat_game',
        'pecah saat game' => 'gambar_pecah_saat_game',

        'warna rusak' => 'warna_rusak',
        'warna aneh' => 'warna_rusak',

        // =====================
        // PENYIMPANAN
        // =====================
        'harddisk bunyi' => 'bunyi_klik_hdd',
        'bunyi klik hdd' => 'bunyi_klik_hdd',
        'bunyi tek tek' => 'bunyi_klik_hdd',
        'hdd bunyi' => 'bunyi_klik_hdd',
        'harddisk berisik' => 'bunyi_klik_hdd',
        'harddisk tidak terbaca' => 'bunyi_klik_hdd',

        'ssd tidak terbaca' => 'ssd_tidak_terdeteksi',
        'ssd tidak terdeteksi' => 'ssd_tidak_terdeteksi',
        'ssd tidak muncul' => 'ssd_tidak_terdeteksi',
        'nvme hilang' => 'ssd_tidak_terdeteksi',
        'nvme tidak terbaca' => 'ssd_tidak_terdeteksi',
        'storage tidak terbaca' => 'ssd_tidak_terdeteksi',
        'disk tidak terbaca' => 'ssd_tidak_terdeteksi',

        // =====================
        // KEYBOARD & TOUCHPAD
        // =====================
        'keyboard tidak berfungsi' => 'tombol_tidak_respon',
        'keyboard rusak' => 'tombol_tidak_respon',
        'keyboard mati' => 'tombol_tidak_respon',
        'tombol keyboard tidak berfungsi' => 'tombol_tidak_respon',
        'beberapa tombol tidak berfungsi' => 'tombol_tidak_respon',
        'keyboard tidak merespon' => 'tombol_tidak_respon',
        'tombol tidak respon' => 'tombol_tidak_respon',
        'keyboard ada tombol tidak respon' => 'tombol_tidak_respon',
        'tombol keyboard stuck' => 'tombol_tidak_respon',
        'keyboard stuck' => 'tombol_tidak_respon',
        'tombol macet' => 'tombol_tidak_respon',
        'papan ketik tidak merespon' => 'tombol_tidak_respon',
        'papan keyboard tidak merespon' => 'tombol_tidak_respon',

        'keyboard mengetik sendiri' => 'ghosting_key',
        'keyboard pencet sendiri' => 'ghosting_key',
        'keyboard error sendiri' => 'ghosting_key',
        'keyboard ngetik sendiri' => 'ghosting_key',
        'tombol menekan sendiri' => 'ghosting_key',
        'ghosting' => 'ghosting_key',
        'keyboard ghosting' => 'ghosting_key',
        'ghost key' => 'ghosting_key',
        'tombol tersentuh sendiri' => 'ghosting_key',

        'touchpad rusak' => 'touchpad_tidak_respon',
        'touchpad tidak berfungsi' => 'touchpad_tidak_respon',
        'touchpad mati' => 'touchpad_tidak_respon',
        'cursor tidak gerak' => 'touchpad_tidak_respon',
        'cursor tidak bergerak' => 'touchpad_tidak_respon',
        'touchpad tidak jalan' => 'touchpad_tidak_respon',
        'touchpad lag' => 'touchpad_tidak_respon',
        'touchpad sensitif' => 'touchpad_tidak_respon',
        'touchpad error' => 'touchpad_tidak_respon',
        'touchpad nggak responsif' => 'touchpad_tidak_respon',
        'trackpad tidak berfungsi' => 'touchpad_tidak_respon',
        'cursor melompat' => 'touchpad_tidak_respon',
        'scroll tidak bekerja' => 'touchpad_tidak_respon',
        'scroll tidak berfungsi' => 'touchpad_tidak_respon',
        'pointer tidak bergerak' => 'touchpad_tidak_respon',

        // =====================
        // AUDIO
        // =====================
        'speaker mati' => 'speaker_tidak_berfungsi',
        'speaker tidak bunyi' => 'audio_hilang',
        'speaker tidak bersuara' => 'audio_hilang',
        'tidak ada suara' => 'audio_hilang',
        'audio hilang' => 'audio_hilang',
        'speaker senyap' => 'speaker_tidak_berfungsi',
        'speaker tidak keluar suara' => 'speaker_tidak_berfungsi',

        'mic tidak terdeteksi' => 'mikrofon_tidak_terdeteksi',
        'mic tidak kedengeran' => 'mikrofon_tidak_berfungsi',
        'tidak ada suara mic' => 'mikrofon_tidak_berfungsi',
        'mikrofon tidak terdeteksi' => 'mikrofon_tidak_terdeteksi',

        'mic rusak' => 'mikrofon_tidak_berfungsi',
        'suara tidak masuk' => 'mikrofon_tidak_berfungsi',
        'mikrofon tidak berfungsi' => 'mikrofon_tidak_berfungsi',

        'mic noise' => 'mikrofon_noise',
        'mikrofon kresek' => 'mikrofon_noise',
        'suara kresek' => 'mikrofon_noise',

        // =====================
        // JARINGAN
        // =====================
        'wifi hilang' => 'wifi_tidak_terdeteksi',
        'wifi tidak muncul' => 'wifi_tidak_terdeteksi',
        'wifi tidak terdeteksi' => 'wifi_tidak_terdeteksi',
        'bluetooth hilang' => 'wifi_tidak_terdeteksi',
        'wifi putus' => 'wifi_tidak_terdeteksi',
        'wifi drop' => 'wifi_tidak_terdeteksi',
        'tidak bisa konek wifi' => 'wifi_tidak_terdeteksi',
        'internet hilang' => 'wifi_tidak_terdeteksi',
        'wifi tidak connect' => 'wifi_tidak_terdeteksi',
        'wifi tidak bisa connect' => 'wifi_tidak_terdeteksi',
        'wifi tidak bisa tersambung' => 'wifi_tidak_terdeteksi',
        'wifi putus nyambung' => 'wifi_tidak_terdeteksi',

        // =====================
        // PORT
        // =====================
        'usb rusak' => 'usb_tidak_berfungsi',
        'port usb mati' => 'usb_tidak_berfungsi',
        'usb tidak berfungsi' => 'usb_tidak_berfungsi',

        // Port/LED/Input mati bersamaan
        'port mati bersamaan' => 'port_dan_led_mati_bersamaan',
        'usb mati bersamaan' => 'port_dan_led_mati_bersamaan',
        'led mati bersamaan' => 'port_dan_led_mati_bersamaan',
        'usb mati semua' => 'port_dan_led_mati_bersamaan',
        'semua port mati' => 'port_dan_led_mati_bersamaan',

        // =====================
        // KAMERA
        // =====================
        'kamera rusak' => 'kamera_tidak_terdeteksi',
        'webcam rusak' => 'kamera_tidak_terdeteksi',
        'camera not detected' => 'kamera_tidak_terdeteksi',
        'kamera tidak muncul' => 'kamera_tidak_terdeteksi',
        'kamera tidak terdeteksi' => 'kamera_tidak_terdeteksi',

        'kamera hitam' => 'kamera_tampilan_hitam',
        'kamera gelap' => 'kamera_tampilan_hitam',
        'webcam hitam' => 'kamera_tampilan_hitam',

        'kamera berkedip' => 'kamera_berkedip_atau_bergaris',
        'kamera bergaris' => 'kamera_berkedip_atau_bergaris',
        'kamera garis garis' => 'kamera_berkedip_atau_bergaris',

        'kamera error' => 'kamera_error',
        'kamera tidak bisa dibuka' => 'kamera_error',

        // =====================
        // TOUCHSCREEN
        // =====================
        'touchscreen tidak respon' => 'touchscreen_tidak_respon',
        'layar sentuh tidak respon' => 'touchscreen_tidak_respon',
        'layar sentuh mati' => 'touchscreen_tidak_respon',
        'touchscreen error' => 'touchscreen_tidak_respon',
        'layar sentuh error' => 'touchscreen_tidak_respon',
        'layar sentuh nggak respon' => 'touchscreen_tidak_respon',

        'ghost touch' => 'touchscreen_ghost_touch',
        'layar sentuh gerak sendiri' => 'touchscreen_ghost_touch',
        'touchscreen gerak sendiri' => 'touchscreen_ghost_touch',
        'layar sentuh bergerak sendiri' => 'touchscreen_ghost_touch',
        'layar sentuh pencet sendiri' => 'touchscreen_ghost_touch',
    ];

    /**
     * Ambil daftar model Gemini yang tersedia untuk API key saat ini.
     * Endpoint: https://generativelanguage.googleapis.com/v1/models?key=
     *
     * @return array<string, mixed>
     */
    public function listModels(): array
    {
        $apiKey = (string) env('GEMINI_API_KEY', '');

        if ($apiKey === '') {
            return [
                'error' => 'GEMINI_API_KEY belum di-set di .env',
            ];
        }

        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1/models?key=%s',
            urlencode($apiKey)
        );

        try {
            $response = Http::timeout(20)
                ->acceptJson()
                ->get($url);

            $json = null;
            try {
                $json = $response->json();
            } catch (Throwable) {
                $json = null;
            }

            Log::info('Gemini listModels status', [
                'status' => $response->status(),
            ]);
            Log::info('Gemini listModels response JSON', [
                'json' => $json,
            ]);

            if (is_array($json)) {
                // Return full JSON response dari Google
                return $json;
            }

            return [
                'status' => $response->status(),
                'body' => $response->body(),
            ];
        } catch (Throwable $e) {
            Log::info('Gemini listModels exception', [
                'message' => $e->getMessage(),
            ]);

            return [
                'error' => 'Gagal mengambil daftar model.',
                'exception' => $e->getMessage(),
            ];
        }
    }

    /**
     * Kirim prompt ke Gemini API (generateContent).
     *
     * @param  string  $prompt
     */
    public function sendPrompt(string $prompt): Response
    {
        $apiKey = (string) env('GEMINI_API_KEY', '');

        if ($apiKey === '') {
            throw new RuntimeException('GEMINI_API_KEY belum di-set di .env');
        }

        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            self::MODEL,
            urlencode($apiKey)
        );

        return Http::timeout(20)
            ->acceptJson()
            ->asJson()
            ->post($url, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
            ]);
    }

    /**
     * Extract gejala hardware laptop dari input user.
     * Mengembalikan array string (contoh: ["cepat panas", "mati sendiri"]).
     */
    public function extractGejala(string $userMessage): array
    {
        $result = $this->extractGejalaResult($userMessage);

        return $result['gejala'];
    }

    /**
     * Extract gejala dengan metadata status + pesan (untuk response user-friendly).
     *
     * @return array{gejala: array<int, string>, status: int, message: string|null}
     */
    public function extractGejalaResult(string $userMessage): array
    {
        $userMessage = trim($userMessage);

        if ($userMessage === '') {
            return [
                'gejala' => [],
                'status' => 200,
                'message' => null,
                'source' => 'local',
            ];
        }

        try {
            $apiKey = (string) env('GEMINI_API_KEY', '');

            if ($apiKey === '') {
                Log::warning('Gemini API key missing, using local fallback', [
                    'user_message' => $userMessage,
                ]);

                return [
                    'gejala' => $this->extractGejalaFallbackLocal($userMessage),
                    'status' => 200,
                    'message' => 'AI belum dikonfigurasi. Hubungi admin untuk menambahkan API key.',
                    'source' => 'local',
                ];
            }

            $prompt = $this->buildExtractionPrompt($userMessage);

            Log::info('Gemini request start', [
                'model' => self::MODEL,
                'input_length' => mb_strlen($userMessage),
                'prompt_snippet' => mb_substr($prompt, 0, 250),
            ]);

            $url = sprintf(
                'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
                self::MODEL,
                urlencode($apiKey)
            );

            $response = Http::timeout(20)
                ->acceptJson()
                ->asJson()
                ->post($url, [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                    ],
                ]);

            $responseJson = null;
            try {
                $responseJson = $response->json();
            } catch (Throwable) {
                $responseJson = null;
            }

            Log::info('Gemini request completed', [
                'status' => $response->status(),
                'source' => 'gemini',
                'json' => $responseJson,
                'body_length' => strlen($response->body()),
            ]);

            if ($response->status() === 429) {
                Log::warning('Gemini rate limited, using local fallback', [
                    'user_message' => $userMessage,
                ]);

                return [
                    'gejala' => $this->extractGejalaFallbackLocal($userMessage),
                    'status' => 200,
                    'message' => 'AI sedang sibuk, menggunakan analisa lokal.',
                    'source' => 'local',
                ];
            }

            if (! $response->successful()) {
                Log::warning('Gemini response unsuccessful, using local fallback', [
                    'status' => $response->status(),
                    'user_message' => $userMessage,
                ]);

                return [
                    'gejala' => $this->extractGejalaFallbackLocal($userMessage),
                    'status' => 200,
                    'message' => 'AI gagal memproses permintaan. Menggunakan analisa lokal.',
                    'source' => 'local',
                    'debug' => [
                        'gemini_json' => $responseJson,
                        'gemini_body' => $response->body(),
                    ],
                ];
            }

            $text = $this->extractTextFromGeminiResponse(is_array($responseJson) ? $responseJson : []);

            Log::info('Gemini model text', [
                'text' => $text,
            ]);

            $parsed = $this->tryParseJsonArray($text);

            if (! $parsed['ok']) {
                Log::warning('Gemini response parsing failed, using local fallback', [
                    'model_text' => $text,
                    'user_message' => $userMessage,
                ]);

                return [
                    'gejala' => $this->extractGejalaFallbackLocal($userMessage),
                    'status' => 200,
                    'message' => 'Parsing respons AI gagal. Menggunakan analisa lokal.',
                    'source' => 'local',
                    'debug' => [
                        'model_text' => $text,
                        'gemini_json' => $responseJson,
                        'gemini_body' => $response->body(),
                    ],
                ];
            }

            return [
                'gejala' => $parsed['items'],
                'status' => 200,
                'message' => null,
                'source' => 'gemini',
            ];
        } catch (Throwable $e) {
            Log::error('Gemini request failed, using local fallback', [
                'message' => $e->getMessage(),
                'user_message' => $userMessage,
            ]);

            return [
                'gejala' => $this->extractGejalaFallbackLocal($userMessage),
                'status' => 200,
                'message' => 'AI sedang mengalami kendala. Menggunakan analisa lokal.',
                'source' => 'local',
            ];
        }
    }

    /**
     * Keyword matching sederhana untuk mendeteksi gejala dari teks user.
     * Contoh: "Laptop saya cepat panas" -> ["panas"]
     *
     * @return array<int, string>
     */
    private function extractGejalaFallbackLocal(string $userMessage): array
    {
        $normalized = $this->normalizeForKeywordMatch($userMessage);

        if ($normalized === '') {
            return [];
        }

        $found = [];

        foreach (self::FALLBACK_KEYWORD_MAP as $keyword => $gejalaCode) {
            $needle = $this->normalizeForKeywordMatch($keyword);

            if ($needle !== '' && str_contains($normalized, $needle)) {
                $found[] = $gejalaCode;
            }
        }

        return array_values(array_unique($found));
    }

    private function normalizeForKeywordMatch(string $text): string
    {
        $text = mb_strtolower($text);

        // samakan delimiter (spasi/hyphen/punctuation) menjadi spasi
        $text = preg_replace('/[^\pL\pN]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }

    private function buildExtractionPrompt(string $userMessage): string
    {
        return <<<PROMPT
Kamu adalah asisten untuk sistem pakar diagnosa kerusakan hardware laptop.

Tugas:
- Dari input pengguna, ekstrak gejala/gejala hardware yang relevan.
- Kembalikan HANYA JSON array berisi string berupa KODE gejala sistem pakar.
- Kode gejala yang dimaksud adalah nilai kolom `gejalas.deskripsi` (contoh: "cepat_panas", "bluescreen").
- Jangan sertakan penjelasan apapun. Jangan pakai markdown/code block.
- Jangan sertakan kode gejala seperti G01. Jangan sertakan kalimat panjang.

Daftar kode gejala yang valid (pilih dari daftar ini):
- layar_gelap, backlight_mati, garis_layar, gambar_samar, layar_berkedip, layar_hilang_timbul, tekan_bezel_memengaruhi_tampilan, monitor_eksternal_normal, lcd_berubah_saat_engsel_digerak, artefak_layar, gambar_pecah_saat_game, warna_rusak
- tidak_ngecas, baterai_cepat_habis, mati_tiba_tiba_saat_baterai_ada, baterai_kembung, status_charging_naik_turun, mati_saat_charger_dicabut, charger_longgar, charger_tidak_terdeteksi, power_led_mati
- bluescreen, restart_sendiri, tidak_bisa_booting, bunyi_beep, laptop_lambat, freeze, os_gagal_load, boot_loop, blank_setelah_boot, boot_lama_tidak_masuk_bios
- bunyi_klik_hdd, ssd_tidak_terdeteksi
- tombol_tidak_respon, ghosting_key, touchpad_tidak_respon, touchscreen_tidak_respon, touchscreen_ghost_touch
- tidak_menyala, tidak_ada_respon, kipas_berisik, cepat_panas, mati_saat_beban_berat, kipas_berputar_lalu_mati
- usb_tidak_berfungsi, port_dan_led_mati_bersamaan, audio_hilang, wifi_tidak_terdeteksi
- mikrofon_tidak_terdeteksi, mikrofon_tidak_berfungsi, mikrofon_noise
- kamera_tidak_terdeteksi, kamera_tampilan_hitam, kamera_berkedip_atau_bergaris, kamera_error

Aturan:
- Output harus valid JSON.
- Jika tidak ada gejala yang cocok, kembalikan [] (array kosong).
- Maksimal 8 item.
- Jangan duplikat.

Input pengguna:
"{$userMessage}"
PROMPT;
    }

    /**
     * Ambil text output dari response Gemini.
     * Format umumnya: candidates[0].content.parts[0].text
     */
    private function extractTextFromGeminiResponse(array $json): string
    {
        $candidates = $json['candidates'] ?? null;
        if (! is_array($candidates) || empty($candidates)) {
            return '';
        }

        $content = $candidates[0]['content'] ?? null;
        $parts = is_array($content) ? ($content['parts'] ?? null) : null;

        if (! is_array($parts) || empty($parts)) {
            return '';
        }

        $text = (string) ($parts[0]['text'] ?? '');

        return trim($text);
    }

    /**
     * Parse JSON array of strings; toleran terhadap code fence.
     */
    private function parseJsonArray(string $text): array
    {
        $text = trim($text);

        if ($text === '') {
            return [];
        }

        // Remove possible markdown fences
        $text = preg_replace('/^```(json)?\s*/i', '', $text) ?? $text;
        $text = preg_replace('/\s*```$/', '', $text) ?? $text;
        $text = trim($text);

        $decoded = json_decode($text, true);

        if (is_array($decoded)) {
            $items = [];
            foreach ($decoded as $item) {
                if (! is_string($item)) {
                    continue;
                }
                $item = trim($item);
                if ($item === '') {
                    continue;
                }
                $items[] = $item;
            }

            return array_values(array_unique($items));
        }

        // Fallback: try to extract first JSON array substring
        if (preg_match('/\[[\s\S]*\]/', $text, $matches) === 1) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                $items = [];
                foreach ($decoded as $item) {
                    if (is_string($item) && trim($item) !== '') {
                        $items[] = trim($item);
                    }
                }

                return array_values(array_unique($items));
            }
        }

        return [];
    }

    /**
     * Coba parse JSON array (validasi bahwa hasilnya array of string).
     *
     * @return array{ok: bool, items: array<int, string>}
     */
    private function tryParseJsonArray(string $text): array
    {
        $items = $this->parseJsonArray($text);

        if (empty($items)) {
            return [
                'ok' => false,
                'items' => [],
            ];
        }

        return [
            'ok' => true,
            'items' => $items,
        ];
    }
}
