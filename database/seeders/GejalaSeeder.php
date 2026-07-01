<?php

namespace Database\Seeders;

use App\Models\Gejala;
use Illuminate\Database\Seeder;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        $gejalas = [
            ['kode' => 'G01', 'deskripsi' => 'layar_gelap', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah layar laptop gelap atau blank saat dinyalakan?'],
            ['kode' => 'G02', 'deskripsi' => 'backlight_mati', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah backlight layar mati?'],
            ['kode' => 'G03', 'deskripsi' => 'garis_layar', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah terdapat garis horizontal atau vertikal pada layar?'],
            ['kode' => 'G04', 'deskripsi' => 'gambar_samar', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah gambar pada layar terlihat samar?'],
            ['kode' => 'G05', 'deskripsi' => 'layar_berkedip', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah layar sering berkedip tidak normal?'],

            ['kode' => 'G06', 'deskripsi' => 'tidak_ngecas', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah laptop tidak mengisi daya saat dicas?'],
            ['kode' => 'G07', 'deskripsi' => 'baterai_cepat_habis', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah baterai laptop cepat habis?'],
            ['kode' => 'G08', 'deskripsi' => 'mati_tiba_tiba_saat_baterai_ada', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah laptop mati tiba-tiba meskipun indikator baterai masih ada?'],

            ['kode' => 'G09', 'deskripsi' => 'bluescreen', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah laptop sering mengalami Blue Screen (BSOD)?'],
            ['kode' => 'G10', 'deskripsi' => 'restart_sendiri', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah laptop sering restart sendiri secara tiba-tiba?'],
            ['kode' => 'G11', 'deskripsi' => 'tidak_bisa_booting', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah laptop tidak bisa booting?'],
            ['kode' => 'G12', 'deskripsi' => 'bunyi_beep', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah terdengar bunyi beep saat laptop dinyalakan?'],
            ['kode' => 'G13', 'deskripsi' => 'laptop_lambat', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah laptop terasa sangat lambat?'],
            ['kode' => 'G14', 'deskripsi' => 'freeze', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah laptop sering freeze atau hang?'],
            ['kode' => 'G15', 'deskripsi' => 'os_gagal_load', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah sistem operasi gagal dimuat?'],

            ['kode' => 'G16', 'deskripsi' => 'bunyi_klik_hdd', 'kategori' => 'Penyimpanan', 'pertanyaan' => 'Apakah terdengar bunyi klik dari HDD?'],

            ['kode' => 'G17', 'deskripsi' => 'tombol_tidak_respon', 'kategori' => 'Keyboard & Touchpad', 'pertanyaan' => 'Apakah ada tombol keyboard yang tidak merespons?'],
            ['kode' => 'G18', 'deskripsi' => 'ghosting_key', 'kategori' => 'Keyboard & Touchpad', 'pertanyaan' => 'Apakah keyboard mengalami ghosting atau tombol menekan sendiri?'],

            ['kode' => 'G19', 'deskripsi' => 'tidak_menyala', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah laptop tidak menyala sama sekali?'],
            ['kode' => 'G20', 'deskripsi' => 'tidak_ada_respon', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah tidak ada respons sama sekali saat tombol power ditekan?'],

            ['kode' => 'G21', 'deskripsi' => 'cepat_panas', 'kategori' => 'Pendingin', 'pertanyaan' => 'Apakah laptop cepat panas saat digunakan?'],
            ['kode' => 'G22', 'deskripsi' => 'kipas_berisik', 'kategori' => 'Pendingin', 'pertanyaan' => 'Apakah kipas laptop berisik atau tidak berputar normal?'],
            ['kode' => 'G23', 'deskripsi' => 'mati_saat_beban_berat', 'kategori' => 'Pendingin', 'pertanyaan' => 'Apakah laptop mati atau restart saat menjalankan aplikasi berat?'],

            ['kode' => 'G24', 'deskripsi' => 'usb_tidak_berfungsi', 'kategori' => 'Port & Periferal', 'pertanyaan' => 'Apakah port USB laptop tidak berfungsi?'],
            ['kode' => 'G25', 'deskripsi' => 'touchpad_tidak_respon', 'kategori' => 'Keyboard & Touchpad', 'pertanyaan' => 'Apakah touchpad laptop tidak merespons dengan normal?'],
            ['kode' => 'G26', 'deskripsi' => 'audio_hilang', 'kategori' => 'Audio', 'pertanyaan' => 'Apakah audio laptop hilang atau tidak keluar?'],
            ['kode' => 'G56', 'deskripsi' => 'speaker_tidak_berfungsi', 'kategori' => 'Audio', 'pertanyaan' => 'Apakah speaker internal laptop tidak mengeluarkan suara?'],
            ['kode' => 'G27', 'deskripsi' => 'wifi_tidak_terdeteksi', 'kategori' => 'Jaringan', 'pertanyaan' => 'Apakah Wi-Fi atau Bluetooth laptop tidak terdeteksi?'],
            ['kode' => 'G28', 'deskripsi' => 'charger_longgar', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah konektor charger longgar atau perlu digerakkan agar mengisi daya?'],

            ['kode' => 'G29', 'deskripsi' => 'artefak_layar', 'kategori' => 'Grafis', 'pertanyaan' => 'Apakah muncul artefak gambar, warna aneh, atau tampilan rusak di layar?'],
            ['kode' => 'G30', 'deskripsi' => 'power_led_mati', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah lampu indikator power tidak menyala saat tombol power ditekan?'],
            ['kode' => 'G31', 'deskripsi' => 'kipas_berputar_lalu_mati', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah kipas sempat berputar lalu laptop mati kembali sebelum masuk Windows?'],
            ['kode' => 'G32', 'deskripsi' => 'boot_lama_tidak_masuk_bios', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah laptop lama menyala dan tidak bisa masuk BIOS atau logo awal?'],
            ['kode' => 'G33', 'deskripsi' => 'port_dan_led_mati_bersamaan', 'kategori' => 'Port & Periferal', 'pertanyaan' => 'Apakah port USB, indikator LED, dan perangkat input mati bersamaan?'],

            ['kode' => 'G34', 'deskripsi' => 'lcd_berubah_saat_engsel_digerak', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah tampilan berubah saat engsel atau posisi layar digerakkan?'],
            ['kode' => 'G35', 'deskripsi' => 'layar_hilang_timbul', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah layar kadang muncul lalu hilang sendiri?'],
            ['kode' => 'G36', 'deskripsi' => 'tekan_bezel_memengaruhi_tampilan', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah menekan bezel layar memengaruhi tampilan?'],
            ['kode' => 'G37', 'deskripsi' => 'monitor_eksternal_normal', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah monitor eksternal menampilkan gambar normal sementara layar laptop bermasalah?'],

            ['kode' => 'G38', 'deskripsi' => 'gambar_pecah_saat_game', 'kategori' => 'Grafis', 'pertanyaan' => 'Apakah gambar pecah atau artefak muncul saat membuka game atau aplikasi grafis?'],
            ['kode' => 'G39', 'deskripsi' => 'warna_rusak', 'kategori' => 'Grafis', 'pertanyaan' => 'Apakah warna tampil tidak normal, bergaris, atau berkedip pada semua tampilan?'],
            ['kode' => 'G40', 'deskripsi' => 'blank_setelah_boot', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah laptop masuk BIOS tetapi blank setelah sistem operasi mulai berjalan?'],

            ['kode' => 'G41', 'deskripsi' => 'ssd_tidak_terdeteksi', 'kategori' => 'Penyimpanan', 'pertanyaan' => 'Apakah SSD atau NVMe tidak terdeteksi di BIOS?'],
            ['kode' => 'G42', 'deskripsi' => 'boot_loop', 'kategori' => 'Boot & Sistem', 'pertanyaan' => 'Apakah laptop terus restart dan tidak pernah masuk sistem operasi?'],

            ['kode' => 'G43', 'deskripsi' => 'charger_tidak_terdeteksi', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah laptop tidak mengenali charger meskipun adaptor terpasang?'],
            ['kode' => 'G44', 'deskripsi' => 'baterai_kembung', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah baterai laptop terlihat kembung atau casing bawah terangkat?'],
            ['kode' => 'G45', 'deskripsi' => 'status_charging_naik_turun', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah status charging naik turun atau putus nyambung saat dicas?'],
            ['kode' => 'G46', 'deskripsi' => 'mati_saat_charger_dicabut', 'kategori' => 'Daya & Baterai', 'pertanyaan' => 'Apakah laptop langsung mati saat charger dicabut?'],

            ['kode' => 'G47', 'deskripsi' => 'kamera_tidak_terdeteksi', 'kategori' => 'Kamera', 'pertanyaan' => 'Apakah kamera tidak terdeteksi di aplikasi kamera atau saat meeting?'],
            ['kode' => 'G48', 'deskripsi' => 'kamera_tampilan_hitam', 'kategori' => 'Kamera', 'pertanyaan' => 'Apakah tampilan kamera hitam/gelap meskipun aplikasinya terbuka?'],
            ['kode' => 'G49', 'deskripsi' => 'kamera_berkedip_atau_bergaris', 'kategori' => 'Kamera', 'pertanyaan' => 'Apakah gambar kamera berkedip atau bergaris?'],
            ['kode' => 'G50', 'deskripsi' => 'kamera_error', 'kategori' => 'Kamera', 'pertanyaan' => 'Apakah aplikasi menampilkan error saat mencoba membuka kamera?'],

            ['kode' => 'G51', 'deskripsi' => 'mikrofon_tidak_terdeteksi', 'kategori' => 'Audio', 'pertanyaan' => 'Apakah mikrofon tidak terdeteksi di pengaturan suara?'],
            ['kode' => 'G52', 'deskripsi' => 'mikrofon_tidak_berfungsi', 'kategori' => 'Audio', 'pertanyaan' => 'Apakah suara tidak masuk saat rekaman atau meeting?'],
            ['kode' => 'G53', 'deskripsi' => 'mikrofon_noise', 'kategori' => 'Audio', 'pertanyaan' => 'Apakah mikrofon menghasilkan noise/kresek terus menerus?'],

            ['kode' => 'G54', 'deskripsi' => 'touchscreen_tidak_respon', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah layar sentuh tidak merespons saat disentuh?'],
            ['kode' => 'G55', 'deskripsi' => 'touchscreen_ghost_touch', 'kategori' => 'Layar', 'pertanyaan' => 'Apakah layar sentuh bergerak sendiri (ghost touch)?'],
        ];

        foreach ($gejalas as $gejala) {
            Gejala::updateOrCreate([
                'kode' => $gejala['kode'],
            ], $gejala);
        }
    }
}
