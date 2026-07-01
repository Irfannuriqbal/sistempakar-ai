<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$codes = [
    'layar_gelap',
    'baterai_cepat_habis',
    'bunyi_klik_hdd',
    'boot_loop',
    'restart_sendiri',
    'bluescreen',
    'tidak_bisa_booting',
    'mati_saat_beban_berat',
];

foreach ($codes as $code) {
    $g = App\Models\Gejala::where('deskripsi', $code)->first();
    echo "\nGEJALA=$code id=" . ($g? $g->id : 'null') . " pertanyaan=" . ($g? $g->pertanyaan : 'null') . "\n";

    if (! $g) {
        continue;
    }

    $rules = App\Models\Rule::whereHas('gejalas', function ($q) use ($g) {
        $q->where('gejala_id', $g->id);
    })->get();

    foreach ($rules as $rule) {
        echo "  RULE={$rule->kode} operator={$rule->operator} kerusakan={$rule->kerusakan->nama}\n";
    }
}
