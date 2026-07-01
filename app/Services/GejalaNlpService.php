<?php

namespace App\Services;

use App\Models\Gejala;
use App\Services\KnowledgeNlpService;
use Illuminate\Database\Eloquent\Collection;

/**
 * NLP layer (FINAL): memahami bahasa alami user, lalu mapping ke knowledge base sistem pakar.
 *
 * Prinsip utama:
 * - NLP tidak membuat diagnosis.
 * - NLP hanya memetakan keluhan user -> kode gejala (kolom `gejalas.deskripsi`).
 * - Diagnosis tetap menggunakan BackwardChainingService agar konsisten dengan sistem manual.
 */
class GejalaNlpService
{
    public function __construct(
        private readonly KnowledgeNlpService $knowledgeNlp
    ) {
    }
    /**
     * Synonym mapping (bahasa manusia -> kode gejala sistem pakar).
     *
     * Kunci = frasa yang mungkin diketik user (dinormalisasi).
     * Nilai = kode gejala (mengacu ke kolom `gejalas.deskripsi`).
     */
    private const SYNONYMS = [
        // PENDINGIN
        'panas' => 'cepat_panas',
        'overheat' => 'cepat_panas',
        'suhu tinggi' => 'cepat_panas',
        'laptop panas' => 'cepat_panas',
        'cpu panas' => 'cepat_panas',
        'prosesor panas' => 'cepat_panas',
        'panas banget' => 'cepat_panas',
        'panas saat main' => 'cepat_panas',
        'panas saat bermain game' => 'cepat_panas',
        'panas saat aplikasi berat' => 'cepat_panas',

        'kipas berisik' => 'kipas_berisik',
        'fan bunyi' => 'kipas_berisik',
        'kipas keras' => 'kipas_berisik',
        'kipas kencang' => 'kipas_berisik',
        'kipas berputar kencang' => 'kipas_berisik',
        'fan berisik' => 'kipas_berisik',
        'suara kipas bising' => 'kipas_berisik',

        'mati saat main game' => 'mati_saat_beban_berat',
        'mati saat aplikasi berat' => 'mati_saat_beban_berat',
        'restart saat game' => 'mati_saat_beban_berat',
        'laptop mati saat game' => 'mati_saat_beban_berat',
        'mati saat render' => 'mati_saat_beban_berat',
        'mati saat kerja berat' => 'mati_saat_beban_berat',

        // BOOT & SISTEM
        'blue screen' => 'bluescreen',
        'bsod' => 'bluescreen',
        'layar biru' => 'bluescreen',
        'windows bluescreen' => 'bluescreen',
        'bsod muncul' => 'bluescreen',

        'restart sendiri' => 'restart_sendiri',
        'reboot sendiri' => 'restart_sendiri',
        'laptop restart sendiri' => 'restart_sendiri',
        'restart sendiri terus' => 'restart_sendiri',
        'reboot sendiri terus' => 'restart_sendiri',
        'restart terus' => 'restart_sendiri',
        'terus restart' => 'restart_sendiri',
        'selalu restart' => 'restart_sendiri',

        'lemot' => 'laptop_lambat',
        'lag' => 'laptop_lambat',
        'ngelag' => 'laptop_lambat',
        'loading lama' => 'laptop_lambat',
        'laptop lambat' => 'laptop_lambat',
        'laptop berat' => 'laptop_lambat',
        'laptop lemot' => 'laptop_lambat',
        'komputer lambat' => 'laptop_lambat',

        'freeze' => 'freeze',
        'hang' => 'freeze',
        'macet' => 'freeze',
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

        'blank setelah boot' => 'blank_setelah_boot',
        'layar hitam setelah masuk windows' => 'blank_setelah_boot',
        'blank setelah masuk windows' => 'blank_setelah_boot',
        'setelah boot blank' => 'blank_setelah_boot',
        'layar blank setelah login' => 'blank_setelah_boot',

        'os gagal load' => 'os_gagal_load',
        'windows gagal load' => 'os_gagal_load',
        'sistem operasi gagal' => 'os_gagal_load',
        'gagal load' => 'os_gagal_load',

        // DAYA & BATERAI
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

        'tidak ngecas' => 'tidak_ngecas',
        'tidak bisa ngecas' => 'tidak_ngecas',
        'tidak mengisi daya' => 'tidak_ngecas',
        'tidak bisa dicas' => 'tidak_ngecas',
        'charger rusak' => 'charger_tidak_terdeteksi',
        'charger tidak bekerja' => 'charger_tidak_terdeteksi',
        'charger tidak terdeteksi' => 'charger_tidak_terdeteksi',
        'charger tidak dikenali' => 'charger_tidak_terdeteksi',
        'adapter tidak terdeteksi' => 'charger_tidak_terdeteksi',
        'charger longgar' => 'charger_longgar',
        'konektor charger longgar' => 'charger_longgar',
        'charger harus digoyang' => 'charger_longgar',
        'colokan charger longgar' => 'charger_longgar',
        'cas putus nyambung' => 'status_charging_naik_turun',
        'charging putus nyambung' => 'status_charging_naik_turun',
        'indikator charging naik turun' => 'status_charging_naik_turun',
        'status charging naik turun' => 'status_charging_naik_turun',
        'charge naik turun' => 'status_charging_naik_turun',
        'baterai kembung' => 'baterai_kembung',
        'batre kembung' => 'baterai_kembung',
        'baterai mengembung' => 'baterai_kembung',
        'casing bawah mengangkat' => 'baterai_kembung',
        'batre' => 'baterai_cepat_habis',

        'mati saat charger dicabut' => 'mati_saat_charger_dicabut',
        'mati kalau charger dicabut' => 'mati_saat_charger_dicabut',
        'langsung mati saat charger dicabut' => 'mati_saat_charger_dicabut',

        'tidak nyala' => 'tidak_menyala',
        'laptop tidak menyala' => 'tidak_menyala',
        'power tidak hidup' => 'tidak_menyala',
        'tidak ada respon' => 'tidak_ada_respon',
        'tidak ada respons' => 'tidak_ada_respon',
        'tidak respons' => 'tidak_ada_respon',
        'tidak bangun' => 'tidak_ada_respon',
        'power led mati' => 'power_led_mati',
        'lampu power mati' => 'power_led_mati',
        'indikator power tidak nyala' => 'power_led_mati',
        'lampu indikator tidak menyala' => 'power_led_mati',

        // KAMERA
        'kamera rusak' => 'kamera_tidak_terdeteksi',
        'webcam rusak' => 'kamera_tidak_terdeteksi',
        'camera not detected' => 'kamera_tidak_terdeteksi',
        'kamera tidak muncul' => 'kamera_tidak_terdeteksi',
        'webcam tidak muncul' => 'kamera_tidak_terdeteksi',
        'kamera error' => 'kamera_error',
        'webcam error' => 'kamera_error',
        'camera error' => 'kamera_error',
        'kamera bermasalah' => 'kamera_error',
        'kamera gagal' => 'kamera_error',
        'kamera tidak bekerja' => 'kamera_error',
        'kamera tidak terdeteksi' => 'kamera_tidak_terdeteksi',
        'webcam tidak terdeteksi' => 'kamera_tidak_terdeteksi',

        'kamera hitam' => 'kamera_tampilan_hitam',
        'kamera gelap' => 'kamera_tampilan_hitam',

        // AUDIO
        'speaker mati' => 'audio_hilang',
        'speaker tidak bunyi' => 'audio_hilang',
        'speaker rusak' => 'audio_hilang',
        'speker tidak bunyi' => 'audio_hilang',
        'speker mati' => 'audio_hilang',
        'speker rusak' => 'audio_hilang',
        'tidak ada suara' => 'audio_hilang',
        'laptop tidak ada suara' => 'audio_hilang',
        'suara tidak keluar' => 'audio_hilang',
        'audio hilang' => 'audio_hilang',
        'suara laptop hilang' => 'audio_hilang',
        'audio tidak keluar' => 'audio_hilang',

        'suara rekaman tidak masuk' => 'mikrofon_tidak_berfungsi',
        'suara mic tidak masuk' => 'mikrofon_tidak_berfungsi',
        'mic tidak berfungsi' => 'mikrofon_tidak_berfungsi',
        'mikrofon tidak berfungsi' => 'mikrofon_tidak_berfungsi',
        'suara meeting tidak masuk' => 'mikrofon_tidak_berfungsi',
        'suara zoom tidak masuk' => 'mikrofon_tidak_berfungsi',
        'microphone tidak berfungsi' => 'mikrofon_tidak_berfungsi',
        'mic rusak' => 'mikrofon_tidak_berfungsi',
        'suara tidak masuk' => 'mikrofon_tidak_berfungsi',
        'mic tidak muncul' => 'mikrofon_tidak_terdeteksi',
        'mic tidak kedengeran' => 'mikrofon_tidak_berfungsi',
        'microphone tidak terdeteksi' => 'mikrofon_tidak_terdeteksi',
        'mic tidak terdeteksi' => 'mikrofon_tidak_terdeteksi',
        'mikrofon tidak terdeteksi' => 'mikrofon_tidak_terdeteksi',
        'mikrofon noise' => 'mikrofon_noise',
        'mic noise' => 'mikrofon_noise',
        'suara mikrofon pecah' => 'mikrofon_noise',
        'suara mikrofon berisik' => 'mikrofon_noise',
        'mikrofon mendesis' => 'mikrofon_noise',

        // KEYBOARD & TOUCHPAD
        'keyboard tidak berfungsi' => 'tombol_tidak_respon',
        'keyboard rusak' => 'tombol_tidak_respon',
        'keyboard mati' => 'tombol_tidak_respon',
        'tombol keyboard tidak berfungsi' => 'tombol_tidak_respon',
        'beberapa tombol tidak berfungsi' => 'tombol_tidak_respon',
        'keyboard tidak merespon' => 'tombol_tidak_respon',
        'keyboard ada tombol tidak respon' => 'tombol_tidak_respon',
        'tombol keyboard stuck' => 'tombol_tidak_respon',
        'keyboard stuck' => 'tombol_tidak_respon',
        'tombol macet' => 'tombol_tidak_respon',
        'tombol tidak merespon' => 'tombol_tidak_respon',
        'papan ketik tidak merespon' => 'tombol_tidak_respon',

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

        // LAYAR SENTUH
        'layar sentuh tidak respon' => 'touchscreen_tidak_respon',
        'touchscreen tidak berfungsi' => 'touchscreen_tidak_respon',
        'layar sentuh ghost touch' => 'touchscreen_ghost_touch',
        'ghost touch' => 'touchscreen_ghost_touch',
        'layar sentuh bergerak sendiri' => 'touchscreen_ghost_touch',

        // JARINGAN
        'wifi hilang' => 'wifi_tidak_terdeteksi',
        'wifi tidak muncul' => 'wifi_tidak_terdeteksi',
        'wifi tidak terdeteksi' => 'wifi_tidak_terdeteksi',
        'bluetooth hilang' => 'wifi_tidak_terdeteksi',
        'bluetooth tidak terdeteksi' => 'wifi_tidak_terdeteksi',
        'wifi putus' => 'wifi_tidak_terdeteksi',
        'wifi drop' => 'wifi_tidak_terdeteksi',
        'tidak bisa konek wifi' => 'wifi_tidak_terdeteksi',
        'internet hilang' => 'wifi_tidak_terdeteksi',
        'wifi tidak connect' => 'wifi_tidak_terdeteksi',
        'wifi tidak bisa connect' => 'wifi_tidak_terdeteksi',
        'wifi tidak bisa tersambung' => 'wifi_tidak_terdeteksi',
        'wifi putus nyambung' => 'wifi_tidak_terdeteksi',

        // LAYAR
        'layar hitam' => 'layar_gelap',
        'black screen' => 'layar_gelap',
        'layar blank' => 'layar_gelap',
        'blank screen' => 'layar_gelap',
        'layar mati' => 'layar_gelap',
        'layar tidak menyala' => 'layar_gelap',
        'layar tidak nyala' => 'layar_gelap',
        'tampilan hilang' => 'layar_gelap',

        'layar redup' => 'backlight_mati',
        'layar pudar' => 'backlight_mati',
        'backlight mati' => 'backlight_mati',
        'lampu layar mati' => 'backlight_mati',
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

        // PENYIMPANAN
        'harddisk bunyi' => 'bunyi_klik_hdd',
        'bunyi klik hdd' => 'bunyi_klik_hdd',
        'hdd bunyi' => 'bunyi_klik_hdd',
        'harddisk tidak terbaca' => 'bunyi_klik_hdd',

        'ssd tidak terbaca' => 'ssd_tidak_terdeteksi',
        'ssd tidak terdeteksi' => 'ssd_tidak_terdeteksi',
        'ssd tidak muncul' => 'ssd_tidak_terdeteksi',
        'nvme hilang' => 'ssd_tidak_terdeteksi',
        'nvme tidak terbaca' => 'ssd_tidak_terdeteksi',
        'storage tidak terbaca' => 'ssd_tidak_terdeteksi',
        'disk tidak terbaca' => 'ssd_tidak_terdeteksi',

        // PORT
        'usb rusak' => 'usb_tidak_berfungsi',
        'port usb mati' => 'usb_tidak_berfungsi',
    ];

    /**
     * Entry point NLP:
     * - Jika Gemini berhasil, gunakan hasil Gemini.
     * - Jika Gemini gagal, gunakan synonym mapping lokal.
     *
     * Output method ini adalah GEJALA dari knowledge base (DB), bukan diagnosis.
     *
     * @param  string  $userMessage Keluhan user (bahasa alami)
     * @param  array<int, string>  $geminiItems JSON array string hasil Gemini (idealnya kode gejala / deskripsi)
     * @param  string|null  $nlpMessage Jika non-null berarti fallback lokal aktif
     */
    public function resolveGejalas(string $userMessage, array $geminiItems, ?string $nlpMessage): Collection
    {
        // 1) Jika Gemini sukses: anggap output berupa kode gejala (gejalas.deskripsi)
        if ($nlpMessage === null) {
            $codes = $this->extractCodesFromGeminiItems($geminiItems);

            if (!empty($codes)) {
                return $this->findGejalasByDeskripsi($codes);
            }

            // Jika Gemini sukses tapi outputnya tidak sesuai (mis. frasa), fallback ke mapping lokal.
        }

        // 2) Fallback lokal: synonym mapping dari chat user
        $codes = $this->extractCodesFromText($userMessage);

        // Jika masih kosong, coba juga dari gemini items (kadang fallback gemini berisi keyword seperti "panas").
        if (empty($codes) && !empty($geminiItems)) {
            $codes = $this->extractCodesFromKeywords($geminiItems);
        }

        // 3) Tambahan: gunakan JSON knowledge layer jika mapping lokal masih kosong.
        if (empty($codes)) {
            $codes = $this->knowledgeNlp->extractCodesFromText($userMessage);
        }

        if (empty($codes) && !empty($geminiItems)) {
            $codes = array_merge($codes, $this->knowledgeNlp->extractCodesFromKeywords($geminiItems));
        }

        return $this->findGejalasByDeskripsi($codes);
    }

    /**
     * Local NLP: cari frasa/frasa kunci yang ada di kamus synonym.
     *
     * @return array<int, string> daftar kode gejala (deskripsi)
     */
    public function extractCodesFromText(string $userMessage): array
    {
        $normalized = $this->normalize($userMessage);

        if ($normalized === '') {
            return [];
        }

        $found = [];

        // Strategi: cek semua synonym apakah muncul sebagai substring.
        // Ini sederhana tapi cukup untuk presentasi kampus dan mudah dikembangkan.
        foreach (self::SYNONYMS as $phrase => $code) {
            $needle = $this->normalize($phrase);
            if ($needle !== '' && str_contains($normalized, $needle)) {
                $found[] = $code;
            }
        }

        return array_values(array_unique($found));
    }

    /**
     * Jika Gemini mengembalikan kode gejala langsung (mis. "cepat_panas"), kita validasi.
     *
     * @param  array<int, string>  $items
     * @return array<int, string>
     */
    private function extractCodesFromGeminiItems(array $items): array
    {
        $out = [];

        foreach ($items as $item) {
            if (!is_string($item)) {
                continue;
            }

            $item = trim($item);
            if ($item === '') {
                continue;
            }

            // Normalisasi kode: lowercase dan underscore.
            $item = mb_strtolower($item);
            $item = str_replace(' ', '_', $item);

            // Filter sederhana agar tidak masuk kalimat panjang.
            if (preg_match('/^[a-z0-9_]{3,60}$/', $item) === 1) {
                $out[] = $item;
            }
        }

        return array_values(array_unique($out));
    }

    /**
     * Jika yang masuk berupa keyword umum (contoh: "panas", "bsod"), mapping memakai kamus.
     *
     * @param  array<int, string>  $keywords
     * @return array<int, string>
     */
    public function extractCodesFromKeywords(array $keywords): array
    {
        $out = [];

        foreach ($keywords as $kw) {
            if (!is_string($kw)) {
                continue;
            }

            $kwNorm = $this->normalize($kw);
            if ($kwNorm === '') {
                continue;
            }

            foreach (self::SYNONYMS as $phrase => $code) {
                if ($this->normalize($phrase) === $kwNorm) {
                    $out[] = $code;
                }
            }
        }

        return array_values(array_unique($out));
    }

    /**
     * Query knowledge base: ambil data gejala yang cocok berdasarkan kode `deskripsi`.
     *
     * @param  array<int, string>  $codes
     */
    private function findGejalasByDeskripsi(array $codes): Collection
    {
        $codes = array_values(array_unique(array_filter(array_map('trim', $codes), fn ($x) => $x !== '')));

        if (empty($codes)) {
            return new Collection();
        }

        return Gejala::query()
            ->whereIn('deskripsi', $codes)
            ->orderBy('kode')
            ->get();
    }

    /**
     * Normalisasi teks untuk pencocokan synonym:
     * - lowercase
     * - hapus tanda baca
     * - rapikan spasi
     */
    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^\pL\pN]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
        $text = trim($text);

        if ($text === '') {
            return $text;
        }

        $typoMap = [
            'batre' => 'baterai',
            'batrai' => 'baterai',
            'kambung' => 'kembung',
            'kembun' => 'kembung',
            'spiker' => 'speaker',
            'mik' => 'mikrofon',
            'lemot' => 'lambat',
            'cepet' => 'cepat',
            'ga' => 'tidak',
            'gak' => 'tidak',
            'ngga' => 'tidak',
        ];

        $patterns = array_map(static fn ($typo) => '/\b' . preg_quote($typo, '/') . '\b/u', array_keys($typoMap));
        $text = preg_replace($patterns, array_values($typoMap), $text) ?? $text;

        return trim($text);
    }
}
