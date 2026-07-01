<?php

namespace Database\Seeders;

use App\Models\Kerusakan;
use Illuminate\Database\Seeder;

class KerusakanSeeder extends Seeder
{
    public function run(): void
    {
        $kerusakans = [
            [
                'kode' => 'K01',
                'nama' => 'Kerusakan Layar',
                'rekomendasi' => 'Ganti panel LCD, cek kabel fleksibel layar, cek backlight'
            ],
            [
                'kode' => 'K02',
                'nama' => 'Kerusakan Baterai',
                'rekomendasi' => 'Cek charger, cek port charging, ganti baterai'
            ],
            [
                'kode' => 'K03',
                'nama' => 'Kerusakan RAM',
                'rekomendasi' => 'Lepas-pasang RAM, bersihkan pin, ganti RAM'
            ],
            [
                'kode' => 'K04',
                'nama' => 'Kerusakan Storage',
                'rekomendasi' => 'Cek HDD/SSD, backup data, ganti storage'
            ],
            [
                'kode' => 'K05',
                'nama' => 'Kerusakan Keyboard',
                'rekomendasi' => 'Bersihkan keyboard, cek fleksibel, ganti keyboard'
            ],
            [
                'kode' => 'K06',
                'nama' => 'Kerusakan Motherboard',
                'rekomendasi' => 'Cek power board, lakukan pengecekan teknisi'
            ],
            [
                'kode' => 'K07',
                'nama' => 'Kerusakan Sistem Pendingin',
                'rekomendasi' => 'Bersihkan fan dan heatsink, ganti thermal paste, atau servis kipas jika putarannya tidak normal.'
            ],
            [
                'kode' => 'K08',
                'nama' => 'Kerusakan DC Jack / Power Input',
                'rekomendasi' => 'Periksa adaptor, port charging, dan jalur power input karena koneksi daya kemungkinan longgar atau putus.'
            ],
            [
                'kode' => 'K09',
                'nama' => 'Kerusakan Port I/O',
                'rekomendasi' => 'Cek port USB, audio, dan konektor eksternal. Jika pin rusak, port perlu diservis atau diganti.'
            ],
            [
                'kode' => 'K10',
                'nama' => 'Kerusakan Wireless Module',
                'rekomendasi' => 'Periksa kartu Wi-Fi/Bluetooth, driver, dan koneksi antena. Ganti modul jika hardware bermasalah.'
            ],
            [
                'kode' => 'K11',
                'nama' => 'Kerusakan Touchpad',
                'rekomendasi' => 'Cek konektor touchpad, driver, dan kondisi fisik panel touchpad. Ganti unit jika tidak merespons.'
            ],
            [
                'kode' => 'K12',
                'nama' => 'Kerusakan Power Circuit Motherboard',
                'rekomendasi' => 'Periksa jalur power, IC regulator, MOSFET, dan komponen motherboard pada bagian suplai daya.'
            ],
            [
                'kode' => 'K13',
                'nama' => 'Kerusakan LCD Cable / Flexible Cable',
                'rekomendasi' => 'Cek kabel fleksibel layar, engsel, dan konektor panel LCD karena gejala biasanya berubah saat posisi layar digerakkan.'
            ],
            [
                'kode' => 'K14',
                'nama' => 'Kerusakan VGA / GPU',
                'rekomendasi' => 'Periksa chip VGA/GPU, thermal paste, pendinginan, dan kemungkinan kerusakan BGA jika muncul artefak grafis atau blank setelah boot.'
            ],
            [
                'kode' => 'K15',
                'nama' => 'Kerusakan SSD / NVMe',
                'rekomendasi' => 'Cek kesehatan SSD/NVMe di BIOS atau diagnostic tool, backup data, lalu ganti storage jika tidak terdeteksi atau boot loop.'
            ],
            [
                'kode' => 'K16',
                'nama' => 'Kerusakan Adaptor / Charger',
                'rekomendasi' => 'Periksa output adaptor, kabel charger, dan pin konektor. Ganti adaptor jika tegangan tidak stabil atau tidak terdeteksi.'
            ],
            [
                'kode' => 'K17',
                'nama' => 'Kerusakan Baterai / Power Management',
                'rekomendasi' => 'Cek baterai, konektor baterai, dan pengaturan power. Ganti baterai bila kembung atau tidak mampu menyuplai daya.'
            ],
            [
                'kode' => 'K18',
                'nama' => 'Kerusakan Kamera / Webcam',
                'rekomendasi' => 'Periksa driver kamera, izin aplikasi, konektor fleksibel kamera, dan kondisi modul webcam. Jika tetap error, lakukan servis atau ganti modul kamera.'
            ],
            [
                'kode' => 'K19',
                'nama' => 'Kerusakan Mikrofon',
                'rekomendasi' => 'Periksa pengaturan input, driver audio, izin aplikasi, dan port/koneksi mic (jika eksternal). Jika hardware bermasalah, lakukan servis atau ganti modul mic.'
            ],
            [
                'kode' => 'K21',
                'nama' => 'Kerusakan Audio',
                'rekomendasi' => 'Periksa driver audio, pengaturan speaker, dan koneksi output audio. Bersihkan port audio jika diperlukan dan ganti komponen audio jika masalah hardware berlanjut.'
            ],
            [
                'kode' => 'K22',
                'nama' => 'Kerusakan Speaker',
                'rekomendasi' => 'Periksa speaker internal, coba headphone eksternal, dan ganti speaker jika tidak ada output audio dari modul speaker.'
            ],
            [
                'kode' => 'K20',
                'nama' => 'Kerusakan Layar Sentuh',
                'rekomendasi' => 'Periksa driver touchscreen, kalibrasi, dan konektor digitizer. Jika tidak merespons/ghost touch berulang, pertimbangkan servis atau penggantian panel/digitizer.'
            ],
        ];

        foreach ($kerusakans as $kerusakan) {
            Kerusakan::updateOrCreate([
                'kode' => $kerusakan['kode'],
            ], $kerusakan);
        }
    }
}
