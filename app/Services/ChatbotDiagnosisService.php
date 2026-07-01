<?php

namespace App\Services;

use App\Models\Gejala;
use App\Models\Kerusakan;
use App\Models\Rule;
use Illuminate\Database\Eloquent\Collection;

class ChatbotDiagnosisService
{
    public function __construct(
        private readonly BackwardChainingService $backwardChaining
    ) {
    }

    /**
     * Integrasi chatbot NLP -> sistem diagnosa manual (backward chaining).
     *
     * Alur:
     * 1) Terima keyword gejala dari NLP (Gemini / fallback lokal)
     * 2) Cocokkan keyword dengan tabel gejala (LIKE matching)
     * 3) Jalankan BackwardChainingService memakai format input lama: [gejala_id => true]
     * 4) Kembalikan response JSON yang bersih untuk frontend chatbot
     *
     * @param  array<int, string>  $keywords
     * @return array<string, mixed>
     */
    public function diagnoseFromKeywords(array $keywords): array
    {
        $keywords = $this->normalizeKeywordArray($keywords);

        // Jika NLP tidak menghasilkan apapun, diagnosa tidak bisa dijalankan.
        if (empty($keywords)) {
            return [
                'matched_gejalas' => new Collection(),
                'gejala_input' => [],
                'analisis' => $this->emptyAnalisis(),
            ];
        }

        // Cocokkan keywords ke tabel gejala.
        $matchedGejalas = $this->matchGejalasByKeywords($keywords);

        // Format input backward chaining harus sama persis dengan sistem manual.
        $gejalaInput = [];
        foreach ($matchedGejalas as $gejala) {
            $gejalaInput[$gejala->id] = true;
        }

        $analisis = $this->backwardChaining->analyzeDiagnosa($gejalaInput);

        return [
            'matched_gejalas' => $matchedGejalas,
            'gejala_input' => $gejalaInput,
            'analisis' => $analisis,
        ];
    }

    /**
     * Jalankan backward chaining dari koleksi gejala knowledge base.
     *
     * Ini adalah jalur FINAL untuk chatbot setelah NLP memetakan keluhan -> `gejalas.deskripsi`.
     * Dengan begitu, diagnosis tetap 100% mengikuti aturan (rules) sistem pakar.
     *
     * @param  Collection<int, Gejala>  $gejalas
     * @return array<string, mixed>
     */
    public function diagnoseFromGejalas(Collection $gejalas): array
    {
        $gejalaInput = [];

        foreach ($gejalas as $gejala) {
            $gejalaInput[$gejala->id] = true;
        }

        $analisis = $this->backwardChaining->analyzeDiagnosa($gejalaInput);

        return [
            'matched_gejalas' => $gejalas,
            'gejala_input' => $gejalaInput,
            'analisis' => $analisis,
        ];
    }

    /**
     * LIKE matching sederhana antara keyword NLP dan data gejala.
     * - Cari di kolom pertanyaan (kalimat panjang)
     * - Cari juga di kolom deskripsi (slug / snake_case)
     *
     * @param  array<int, string>  $keywords
     * @return Collection<int, Gejala>
     */
    private function matchGejalasByKeywords(array $keywords): Collection
    {
        $selected = new Collection();

        foreach ($keywords as $keyword) {
            $patterns = $this->buildKeywordPatterns($keyword);

            $gejala = Gejala::query()
                ->where(function ($q) use ($patterns) {
                    foreach ($patterns as $pattern) {
                        $like = '%' . $pattern . '%';
                        $q->orWhere('pertanyaan', 'like', $like)
                            ->orWhere('deskripsi', 'like', $like);
                    }
                })
                ->orderBy('kode')
                ->first();

            if ($gejala instanceof Gejala) {
                $selected->add($gejala);
            }
        }

        // Hilangkan duplikat gejala jika beberapa keyword mengarah ke gejala yang sama.
        $unique = $selected->unique('id')->values();

        return new Collection($unique->all());
    }

    /**
     * Ubah keyword NLP menjadi beberapa variasi sederhana untuk LIKE.
     * Contoh: "blue screen" -> ["blue screen", "bluescreen", "bsod"]
     *
     * @return array<int, string>
     */
    private function buildKeywordPatterns(string $keyword): array
    {
        $keyword = trim(mb_strtolower($keyword));

        if ($keyword === '') {
            return [];
        }

        $patterns = [
            $keyword,
            str_replace(' ', '_', $keyword),
            str_replace(' ', '', $keyword),
        ];

        // Sedikit sinonim untuk meningkatkan peluang match tanpa merombak rule.
        $synonyms = [
            'mati sendiri' => ['restart sendiri', 'mati tiba tiba'],
            'blue screen' => ['bsod', 'bluescreen'],
        ];

        if (isset($synonyms[$keyword])) {
            foreach ($synonyms[$keyword] as $syn) {
                $patterns[] = $syn;
                $patterns[] = str_replace(' ', '_', $syn);
                $patterns[] = str_replace(' ', '', $syn);
            }
        }

        $patterns = array_values(array_unique(array_filter($patterns, fn ($x) => $x !== '')));

        return $patterns;
    }

    /**
     * Format label gejala agar enak dibaca di chatbot.
     * Mengambil dari pertanyaan manual, lalu dirapikan menjadi frasa.
     */
    public function formatGejalaLabel(Gejala $gejala): string
    {
        $text = (string) $gejala->pertanyaan;
        $text = trim($text);

        // Hilangkan prefix "Apakah" agar menjadi pernyataan.
        $text = preg_replace('/^apakah\s+/iu', '', $text) ?? $text;
        $text = rtrim($text, " ?\t\n\r\0\x0B");

        // Kapitalisasi huruf pertama.
        if ($text !== '') {
            $text = mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
        }

        return $text;
    }

    /**
     * Pecah rekomendasi kerusakan menjadi list solusi.
     * Rekomendasi pada seed biasanya dipisah koma.
     *
     * @return array<int, string>
     */
    public function parseSolusi(?Kerusakan $kerusakan): array
    {
        if (!($kerusakan instanceof Kerusakan)) {
            return [];
        }

        $raw = (string) ($kerusakan->rekomendasi ?? '');
        $raw = trim($raw);

        if ($raw === '') {
            return [];
        }

        // Split by comma or newline.
        $parts = preg_split('/\r\n|\r|\n|\s*,\s*/', $raw) ?: [];
        $parts = array_values(array_filter(array_map('trim', $parts), fn ($x) => $x !== ''));

        return array_values(array_unique($parts));
    }

    public function getCandidateDiagnoses(Collection $gejalas): array
    {
        $gejalaIds = $gejalas->pluck('id')->filter()->values()->all();

        if (empty($gejalaIds)) {
            return [];
        }

        $rules = Rule::with('kerusakan', 'gejalas')
            ->whereHas('gejalas', function ($query) use ($gejalaIds) {
                $query->whereIn('gejala_id', $gejalaIds);
            })
            ->get();

        $candidates = [];

        foreach ($rules as $rule) {
            if (! $rule->kerusakan) {
                continue;
            }

            $matchCount = count(array_intersect($gejalaIds, $rule->gejalas->pluck('id')->all()));
            $name = $rule->kerusakan->nama;

            if (! isset($candidates[$name]) || $matchCount > $candidates[$name]) {
                $candidates[$name] = $matchCount;
            }
        }

        arsort($candidates);

        $results = array_values(array_keys(array_slice($candidates, 0, 4, true)));

        $gejalaCodes = Gejala::whereIn('id', $gejalaIds)->pluck('deskripsi')->all();
        $screenCandidates = [];

        if (in_array('layar_gelap', $gejalaCodes, true)) {
            $screenCandidates[] = 'Kerusakan Layar';
        }

        if (in_array('backlight_mati', $gejalaCodes, true)) {
            $screenCandidates[] = 'Backlight';
        }

        if (in_array('gambar_samar', $gejalaCodes, true)) {
            $screenCandidates[] = 'Backlight';
            $screenCandidates[] = 'Kerusakan LCD Cable / Flexible Cable';
        }

        if (! empty($screenCandidates)) {
            if (empty($results)) {
                $results = [
                    'Kerusakan Layar',
                    'Backlight',
                    'Kerusakan LCD Cable / Flexible Cable',
                ];
            } else {
                $results = array_values(array_unique(array_merge($screenCandidates, $results)));
            }
        }

        return $results;
    }

    public function getKerusakanExplanation(Kerusakan $kerusakan): array
    {
        $map = [
            'K01' => [
                'causes' => [
                    'Panel LCD rusak atau retak.',
                    'Kabel fleksibel layar longgar atau rusak.',
                    'Backlight bermasalah.',
                    'Jalur display pada motherboard bermasalah.',
                ],
                'check_steps' => [
                    'Hubungkan monitor eksternal untuk membandingkan tampilan.',
                    'Masuk BIOS dan perhatikan apakah tampilan normal.',
                    'Gerakkan engsel layar perlahan untuk melihat apakah tampilan berubah.',
                    'Periksa apakah garis tetap muncul atau layar hilang saat dikompres.',
                ],
                'recommendations' => [
                    'Ganti panel LCD jika layar tetap gelap atau bergaris.',
                    'Periksa dan ganti kabel fleksibel layar jika longgar atau rusak.',
                    'Perbaiki atau ganti backlight jika layar redup.',
                    'Periksa jalur display motherboard jika tampilan berubah dengan posisi layar.',
                ],
            ],
            'K02' => [
                'causes' => [
                    'Baterai sudah aus atau kapasitas menurun.',
                    'Sistem manajemen daya tidak bekerja optimal.',
                    'Charger atau port charging bermasalah.',
                ],
                'check_steps' => [
                    'Periksa level baterai dan apakah daya cepat turun.',
                    'Coba hidupkan laptop dengan charger terpasang dan cabut kembali.',
                    'Periksa apakah charger dan port charging terhubung dengan baik.',
                ],
                'recommendations' => [
                    'Ganti baterai jika sudah kembung atau tidak mampu menyuplai daya.',
                    'Perbaiki atau ganti charger dan port charging jika tidak stabil.',
                    'Periksa pengaturan power management dan driver baterai.',
                ],
            ],
            'K03' => [
                'causes' => [
                    'RAM kurang atau rusak.',
                    'Memori terpasang tidak rapih atau konektor kotor.',
                    'Sistem sering swap karena penggunaan memori berlebih.',
                ],
                'check_steps' => [
                    'Lepas-pasang modul RAM dan bersihkan pin konektor.',
                    'Jalankan task ringan dan bandingkan respons sistem.',
                    'Periksa penggunaan memori melalui task manager atau BIOS.',
                ],
                'recommendations' => [
                    'Ganti atau tambahkan RAM jika sering lambat atau freeze.',
                    'Bersihkan slot RAM dan pastikan modul terpasang kuat.',
                    'Gunakan modul RAM resmi yang kompatibel dengan motherboard.',
                ],
            ],
            'K04' => [
                'causes' => [
                    'Storage HDD/SSD rusak atau aus.',
                    'Head disk HDD terpengaruh suara klik.',
                    'Konektor SATA/PCIe longgar atau kotor.',
                ],
                'check_steps' => [
                    'Periksa apakah storage terdeteksi di BIOS.',
                    'Dengarkan bunyi klik atau getaran tidak normal dari HDD.',
                    'Cek kesehatan storage dengan tool diagnostik jika bisa.',
                ],
                'recommendations' => [
                    'Backup data segera jika terdengar bunyi klik HDD.',
                    'Ganti storage bila tidak terdeteksi atau performa buruk.',
                    'Bersihkan dan pasang kembali konektor storage dengan rapi.',
                ],
            ],
            'K05' => [
                'causes' => [
                    'Konektor keyboard kotor atau longgar.',
                    'Tombol terjebak atau mekanisme rusak.',
                    'Driver keyboard bermasalah.',
                ],
                'check_steps' => [
                    'Uji tombol satu per satu apakah merespon normal.',
                    'Periksa apakah ada kotoran atau cairan di bawah tombol.',
                    'Coba keyboard eksternal untuk membandingkan respons.',
                ],
                'recommendations' => [
                    'Bersihkan keyboard dengan hati-hati.',
                    'Perbaiki atau ganti mekanisme tombol yang macet.',
                    'Ganti keyboard atau kabel fleksibel jika rusak.',
                ],
            ],
            'K06' => [
                'causes' => [
                    'Komponen motherboard rusak atau konslet.',
                    'Power supply internal tidak stabil.',
                    'Kerusakan pada IC pengontrol sistem.',
                ],
                'check_steps' => [
                    'Periksa apakah ada bau terbakar atau komponen terbakar.',
                    'Cek apakah semua konektor power dan periferal terpasang benar.',
                    'Lakukan uji POST dan perhatikan kode LED atau bunyi beep.',
                ],
                'recommendations' => [
                    'Bawa ke teknisi untuk pengecekan motherboard lebih lanjut.',
                    'Ganti komponen regulator daya atau board jika ditemukan kerusakan.',
                    'Pastikan tidak ada short pada board akibat kelembapan atau debu.',
                ],
            ],
            'K07' => [
                'causes' => [
                    'Kipas pendingin tersumbat debu.',
                    'Thermal paste sudah mengering.',
                    'Kipas tidak berputar normal atau sensor suhu bermasalah.',
                ],
                'check_steps' => [
                    'Periksa aliran udara di ventilasi dan fan.',
                    'Cek apakah kipas berputar saat laptop menyala.',
                    'Pantau suhu CPU/GPU jika aplikasi monitoring tersedia.',
                ],
                'recommendations' => [
                    'Bersihkan heatsink dan kipas dari debu.',
                    'Ganti thermal paste dan servis kipas jika perlu.',
                    'Periksa sensor suhu dan pastikan pendinginan bekerja.',
                ],
            ],
            'K08' => [
                'causes' => [
                    'Port charging longgar atau rusak.',
                    'Adaptor tidak kompatibel atau rusak.',
                    'Jalur input daya pada motherboard terganggu.',
                ],
                'check_steps' => [
                    'Cek adaptor dan kabel charger di perangkat lain.',
                    'Periksa kondisi pin port charging dan konektor.',
                    'Uji dengan adaptor lain jika memungkinkan.',
                ],
                'recommendations' => [
                    'Ganti adaptor jika tidak mengeluarkan tegangan konsisten.',
                    'Perbaiki atau ganti port charging jika longgar.',
                    'Periksa jalur daya motherboard jika port terlihat rusak.',
                ],
            ],
            'K09' => [
                'causes' => [
                    'Port USB atau port I/O lain kotor atau rusak.',
                    'Solderan port longgar di motherboard.',
                    'Perangkat eksternal tidak kompatibel.',
                ],
                'check_steps' => [
                    'Coba port berbeda untuk perangkat USB atau audio.',
                    'Periksa apakah port terlihat longgar atau patah.',
                    'Bersihkan port dari debu dengan hati-hati.',
                ],
                'recommendations' => [
                    'Ganti port I/O yang rusak atau perbaiki solderannya.',
                    'Pastikan perangkat eksternal kompatibel dan terpasang dengan benar.',
                    'Bersihkan port secara teratur dari debu dan kotoran.',
                ],
            ],
            'K10' => [
                'causes' => [
                    'Modul Wi-Fi/Bluetooth rusak atau tidak terpasang.',
                    'Antenna internal lepas atau putus.',
                    'Driver jaringan rusak atau tidak terpasang.',
                ],
                'check_steps' => [
                    'Periksa apakah modul wireless terdeteksi di BIOS.',
                    'Cek pengaturan Wi-Fi/Bluetooth dan status driver.',
                    'Uji koneksi dengan perangkat lain jika tersedia.',
                ],
                'recommendations' => [
                    'Ganti modul wireless jika tidak terdeteksi atau sinyal lemah.',
                    'Perbaiki kabel antenna internal jika longgar.',
                    'Perbarui atau instal ulang driver jaringan.',
                ],
            ],
            'K11' => [
                'causes' => [
                    'Konektor touchpad kotor atau longgar.',
                    'Driver touchpad bermasalah.',
                    'Panel touchpad rusak atau short.',
                ],
                'check_steps' => [
                    'Coba restart sistem dan periksa respons touchpad.',
                    'Periksa apakah cursor bergerak saat disentuh panel.',
                    'Coba touchpad di BIOS atau menu awal.',
                ],
                'recommendations' => [
                    'Bersihkan touchpad dan konektor internal.',
                    'Perbarui driver touchpad atau reset pengaturannya.',
                    'Ganti touchpad jika tidak merespons dalam kondisi normal.',
                ],
            ],
            'K12' => [
                'causes' => [
                    'Bagian power circuit motherboard rusak atau konslet.',
                    'Komponen regulator tegangan bermasalah.',
                    'Sambungan kabel internal tidak stabil.',
                ],
                'check_steps' => [
                    'Periksa apakah laptop bisa menyala tanpa baterai hanya dengan charger.',
                    'Perhatikan indikator LED daya saat charger terpasang.',
                    'Cek apakah ada komponen yang panas berlebihan pada motherboard.',
                ],
                'recommendations' => [
                    'Perbaiki atau ganti power circut pada motherboard.',
                    'Uji charger dan baterai terpisah untuk isolasi masalah.',
                    'Gunakan teknisi untuk diagnosa board lebih lanjut.',
                ],
            ],
            'K13' => [
                'causes' => [
                    'Kabel fleksibel layar longgar atau rusak.',
                    'Engsel layar menyebabkan kontak longgar.',
                    'Konektor LCD pada motherboard bermasalah.',
                ],
                'check_steps' => [
                    'Gerakkan engsel layar perlahan dan amati perubahan tampilan.',
                    'Periksa apakah layar berubah saat posisi layar diganti.',
                    'Cek tampilan dengan monitor eksternal untuk membandingkan.',
                ],
                'recommendations' => [
                    'Perbaiki atau ganti kabel fleksibel layar.',
                    'Perbaiki sambungan antara kabel dan motherboard.',
                    'Ganti modul kabel jika tampilan berubah saat engsel digerakkan.',
                ],
            ],
            'K14' => [
                'causes' => [
                    'GPU/VGA overheating atau rusak.',
                    'Thermal paste sudah kering pada chip grafis.',
                    'Solder BGA pada GPU bermasalah.',
                ],
                'check_steps' => [
                    'Periksa artefak grafis atau blank screen saat boot.',
                    'Cek apakah monitor eksternal juga bermasalah.',
                    'Periksa suhu GPU saat laptop berjalan.',
                ],
                'recommendations' => [
                    'Bersihkan pendingin GPU dan ganti thermal paste.',
                    'Perbaiki atau ganti modul GPU jika ada kerusakan fisik.',
                    'Lakukan servis BGA jika solder GPU bermasalah.',
                ],
            ],
            'K15' => [
                'causes' => [
                    'SSD/NVMe rusak atau tidak terdeteksi.',
                    'Konektor PCIe/SATA longgar.',
                    'Drive mengalami bad sector atau korupsi firmware.',
                ],
                'check_steps' => [
                    'Periksa apakah SSD/NVMe terdeteksi di BIOS.',
                    'Coba cabut dan pasang kembali storage dengan hati-hati.',
                    'Jalankan tool diagnostik storage jika tersedia.',
                ],
                'recommendations' => [
                    'Backup data jika storage masih terdeteksi.',
                    'Ganti SSD/NVMe jika tidak terbaca atau boot loop.',
                    'Perbaiki konektor storage jika longgar atau kotor.',
                ],
            ],
            'K16' => [
                'causes' => [
                    'Adaptor atau kabel charger rusak.',
                    'Pin konektor charger bengkok atau patah.',
                    'Sambungan adaptor ke port tidak stabil.',
                ],
                'check_steps' => [
                    'Uji adaptor dengan perangkat lain jika memungkinkan.',
                    'Periksa kondisi pin dan kabel charger.',
                    'Coba charger lain untuk memastikan adaptor rusak.',
                ],
                'recommendations' => [
                    'Ganti adaptor atau kabel charger yang rusak.',
                    'Perbaiki port charger jika pin bengkok atau longgar.',
                    'Gunakan adaptor dengan output benar dan stabil.',
                ],
            ],
            'K17' => [
                'causes' => [
                    'Baterai sudah aus atau kembung.',
                    'Sistem power management tidak bekerja optimal.',
                    'BIOS/driver power bermasalah.',
                ],
                'check_steps' => [
                    'Periksa baterai secara visual apakah kembung.',
                    'Coba jalankan laptop hanya dengan baterai atau charger.',
                    'Periksa pengaturan power di sistem operasi.',
                ],
                'recommendations' => [
                    'Ganti baterai jika kembung atau tidak menahan daya.',
                    'Perbarui driver power management dan BIOS.',
                    'Periksa konektor baterai dan jalur power internal.',
                ],
            ],
            'K18' => [
                'causes' => [
                    'Modul kamera rusak atau tidak terpasang.',
                    'Driver webcam bermasalah.',
                    'Konektor kamera longgar.',
                ],
                'check_steps' => [
                    'Periksa apakah kamera terdeteksi di pengaturan sistem.',
                    'Coba aplikasi kamera lain untuk menguji tampilan.',
                    'Pastikan tidak ada penutup kamera atau izin aplikasi tertutup.',
                ],
                'recommendations' => [
                    'Perbarui atau instal ulang driver kamera.',
                    'Periksa kabel fleksibel kamera dan konektornya.',
                    'Ganti modul webcam jika tetap tidak terdeteksi atau hitam.',
                ],
            ],
            'K19' => [
                'causes' => [
                    'Driver audio/microphone bermasalah.',
                    'Port atau konektor mikrofon rusak.',
                    'Modul mikrofon internal rusak.',
                ],
                'check_steps' => [
                    'Periksa apakah mikrofon terdeteksi di pengaturan suara.',
                    'Coba rekam suara atau gunakan aplikasi meeting.',
                    'Pastikan izin aplikasi mikrofon diberikan.',
                ],
                'recommendations' => [
                    'Perbarui driver audio dan mikrofon.',
                    'Periksa koneksi port mikrofon atau headset.',
                    'Ganti modul mikrofon jika hardware tidak merespons.',
                ],
            ],
            'K21' => [
                'causes' => [
                    'Driver audio speaker tidak aktif atau rusak.',
                    'Output audio tertutup atau port audio bermasalah.',
                    'Komponen audio internal mengalami gangguan.',
                ],
                'check_steps' => [
                    'Periksa pengaturan volume dan output audio sistem.',
                    'Coba speaker eksternal atau headphone jika tersedia.',
                    'Perbarui driver audio dan restart sistem.',
                ],
                'recommendations' => [
                    'Perbaiki atau ganti komponen audio jika speaker internal tidak berfungsi.',
                    'Bersihkan port audio dan periksa konektor headphone.',
                    'Instal ulang driver audio jika masalah terkait software.',
                ],
            ],
            'K22' => [
                'causes' => [
                    'Speaker internal rusak atau koneksi speaker longgar.',
                    'Driver audio tidak mengarahkan output ke speaker internal.',
                    'Modul speaker internal mengalami kerusakan hardware.',
                ],
                'check_steps' => [
                    'Periksa apakah speaker internal terdeteksi di sistem operasi.',
                    'Coba output audio dengan headphone untuk membandingkan.',
                    'Pastikan tidak ada mute hardware dan volume sudah dinaikkan.',
                ],
                'recommendations' => [
                    'Ganti modul speaker internal jika tidak ada output suara.',
                    'Perbaiki konektor speaker atau kabel internal jika longgar.',
                    'Perbarui driver audio dan set output ke speaker internal yang benar.',
                ],
            ],
            'K20' => [
                'causes' => [
                    'Driver layar sentuh bermasalah.',
                    'Konektor digitizer longgar.',
                    'Panel touchscreen rusak.',
                ],
                'check_steps' => [
                    'Periksa apakah sentuhan bereaksi di BIOS atau menu awal.',
                    'Coba kalibrasi touchscreen jika tersedia.',
                    'Periksa apakah gerakan layar sendiri terjadi saat tidak disentuh.',
                ],
                'recommendations' => [
                    'Perbarui driver touchscreen.',
                    'Bersihkan layar sentuh dan periksa koneksinya.',
                    'Ganti panel touchscreen jika tetap ghost touch atau tidak merespons.',
                ],
            ],
        ];

        return $map[$kerusakan->kode] ?? [
            'causes' => [],
            'check_steps' => [],
            'recommendations' => $this->parseSolusi($kerusakan),
        ];
    }

    /**
     * Bersihkan array keyword NLP.
     *
     * @param  array<int, mixed>  $keywords
     * @return array<int, string>
     */
    private function normalizeKeywordArray(array $keywords): array
    {
        $out = [];

        foreach ($keywords as $item) {
            if (!is_string($item)) {
                continue;
            }

            $item = trim($item);
            if ($item === '') {
                continue;
            }

            $out[] = $item;
        }

        return array_values(array_unique($out));
    }

    /**
     * Bentuk analisis kosong agar frontend konsisten.
     *
     * @return array<string, mixed>
     */
    private function emptyAnalisis(): array
    {
        return [
            'kerusakan' => null,
            'rule' => null,
            'matched_count' => 0,
            'total_gejala' => 0,
            'score' => 0,
            'matched_gejalas' => [],
            'match_percentage' => 0,
        ];
    }
}
