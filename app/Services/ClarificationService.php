<?php

namespace App\Services;

class ClarificationService
{
    private const CATEGORIES = [
        'LAYAR' => [
            'triggers' => [
                'layar rusak',
                'lcd rusak',
                'layar bermasalah',
            ],
            'message' => 'Saya perlu informasi tambahan mengenai layar laptop Anda.',
            'options' => [
                'layar hitam?',
                'layar berkedip?',
                'layar bergaris?',
                'gambar terlihat samar?',
            ],
        ],
        'KAMERA' => [
            'triggers' => [
                'kamera rusak',
                'webcam rusak',
                'kamera bermasalah',
            ],
            'message' => 'Saya perlu informasi tambahan mengenai kamera laptop Anda.',
            'options' => [
                'kamera tidak terdeteksi?',
                'tampilan kamera hitam?',
                'kamera berkedip atau bergaris?',
                'muncul error saat membuka kamera?',
            ],
        ],
        'BATERAI' => [
            'triggers' => [
                'baterai rusak',
                'baterai bermasalah',
                'masalah baterai',
            ],
            'message' => 'Saya perlu informasi tambahan mengenai baterai laptop Anda.',
            'options' => [
                'baterai cepat habis?',
                'baterai kembung?',
                'laptop mati saat charger dicabut?',
                'tidak bisa mengisi daya?',
            ],
        ],
        'AUDIO' => [
            'triggers' => [
                'audio rusak',
                'suara rusak',
                'speaker bermasalah',
            ],
            'message' => 'Saya perlu informasi tambahan mengenai audio laptop Anda.',
            'options' => [
                'speaker tidak bunyi?',
                'mikrofon tidak terdeteksi?',
                'suara rekaman tidak masuk?',
                'mikrofon mengeluarkan noise?',
            ],
        ],
        'KEYBOARD' => [
            'triggers' => [
                'keyboard rusak',
                'keyboard bermasalah',
            ],
            'message' => 'Saya perlu informasi tambahan mengenai keyboard laptop Anda.',
            'options' => [
                'ada tombol yang tidak merespons?',
                'keyboard mengetik sendiri?',
                'seluruh keyboard tidak berfungsi?',
            ],
        ],
        'TOUCHPAD' => [
            'triggers' => [
                'touchpad rusak',
                'touchpad bermasalah',
            ],
            'message' => 'Saya perlu informasi tambahan mengenai touchpad laptop Anda.',
            'options' => [
                'cursor tidak bergerak?',
                'touchpad tidak merespons?',
                'touchpad bergerak sendiri?',
            ],
        ],
        'WIFI' => [
            'triggers' => [
                'wifi rusak',
                'internet tidak jalan',
                'jaringan bermasalah',
            ],
            'message' => 'Saya perlu informasi tambahan mengenai koneksi jaringan laptop Anda.',
            'options' => [
                'wifi tidak muncul?',
                'bluetooth tidak muncul?',
                'adapter jaringan tidak terdeteksi?',
            ],
        ],
        'GENERAL' => [
            'triggers' => [
                'laptop rusak',
                'laptop error',
                'laptop bermasalah',
                'laptop tidak normal',
                'laptop kenapa ya',
                'laptop saya rusak',
                'laptop saya error',
                'laptop ga normal',
            ],
            'message' => "Saya perlu informasi tambahan untuk membantu diagnosis.\n\nBagian mana yang bermasalah?",
            'options' => [
                'Layar',
                'Keyboard',
                'Touchpad',
                'Kamera',
                'Audio / Speaker',
                'WiFi / Bluetooth',
                'Baterai / Charger',
                'Performa (lemot, hang, panas)',
                'Tidak bisa menyala',
            ],
            'footer' => 'Silakan pilih salah satu atau jelaskan lebih detail.',
        ],
    ];

    public function suggestClarification(string $userMessage): ?array
    {
        $normalized = $this->normalize($userMessage);

        foreach (self::CATEGORIES as $category => $data) {
            foreach ($data['triggers'] as $trigger) {
                if (str_contains($normalized, $this->normalize($trigger))) {
                    return [
                        'category' => $category,
                        'message' => $data['message'],
                        'options' => $data['options'],
                        'footer' => 'Silakan jelaskan lebih detail.',
                    ];
                }
            }
        }

        return null;
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^
\n\pL\pN]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }
}
