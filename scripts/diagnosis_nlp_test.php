<?php

use App\Services\ChatbotDiagnosisService;
use App\Services\GejalaNlpService;
use App\Services\BackwardChainingService;
use App\Services\KnowledgeNlpService;
use Illuminate\Foundation\Application;
use Illuminate\Filesystem\Filesystem;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$nlp = new GejalaNlpService(new KnowledgeNlpService());
$diagnosisService = new ChatbotDiagnosisService(new BackwardChainingService());

$testCases = [
    // KAMERA
    ['input' => 'kamera rusak', 'expectedCodes' => ['kamera_tidak_terdeteksi'], 'expectedDiagnosis' => ['kamera', 'webcam']],
    ['input' => 'kamera tidak muncul', 'expectedCodes' => ['kamera_tidak_terdeteksi'], 'expectedDiagnosis' => ['kamera', 'webcam']],
    ['input' => 'kamera hitam', 'expectedCodes' => ['kamera_tampilan_hitam'], 'expectedDiagnosis' => ['kamera', 'webcam']],
    ['input' => 'webcam rusak', 'expectedCodes' => ['kamera_tidak_terdeteksi'], 'expectedDiagnosis' => ['kamera', 'webcam']],
    ['input' => 'webcam tidak terdeteksi', 'expectedCodes' => ['kamera_tidak_terdeteksi'], 'expectedDiagnosis' => ['kamera', 'webcam']],
    ['input' => 'webcam error', 'expectedCodes' => ['kamera_error'], 'expectedDiagnosis' => ['kamera', 'webcam']],

    // WIFI & JARINGAN
    ['input' => 'wifi hilang', 'expectedCodes' => ['wifi_tidak_terdeteksi'], 'expectedDiagnosis' => ['wireless', 'wifi', 'network']],
    ['input' => 'wifi tidak muncul', 'expectedCodes' => ['wifi_tidak_terdeteksi'], 'expectedDiagnosis' => ['wireless', 'wifi', 'network']],
    ['input' => 'bluetooth hilang', 'expectedCodes' => ['wifi_tidak_terdeteksi'], 'expectedDiagnosis' => ['wireless', 'wifi', 'network']],
    ['input' => 'bluetooth tidak terdeteksi', 'expectedCodes' => ['wifi_tidak_terdeteksi'], 'expectedDiagnosis' => ['wireless', 'wifi', 'network']],

    // LAYAR
    ['input' => 'layar hitam', 'expectedCodes' => ['layar_gelap'], 'expectedDiagnosis' => ['layar', 'screen', 'tampilan']],
    ['input' => 'black screen', 'expectedCodes' => ['layar_gelap'], 'expectedDiagnosis' => ['layar', 'screen', 'tampilan']],
    ['input' => 'layar berkedip', 'expectedCodes' => ['layar_berkedip'], 'expectedDiagnosis' => ['layar', 'screen', 'tampilan']],
    ['input' => 'layar bergaris', 'expectedCodes' => ['garis_layar'], 'expectedDiagnosis' => ['layar', 'screen', 'tampilan']],
    ['input' => 'garis muncul di layar', 'expectedCodes' => ['garis_layar'], 'expectedDiagnosis' => ['layar', 'screen', 'tampilan']],
    ['input' => 'gambar samar', 'expectedCodes' => ['gambar_samar'], 'expectedDiagnosis' => ['layar', 'screen', 'tampilan']],

    // AUDIO
    ['input' => 'speaker tidak bunyi', 'expectedCodes' => ['audio_hilang'], 'expectedDiagnosis' => ['audio', 'speaker', 'microphone', 'mikrofon']],
    ['input' => 'suara laptop hilang', 'expectedCodes' => ['audio_hilang'], 'expectedDiagnosis' => ['audio', 'speaker', 'microphone', 'mikrofon']],
    ['input' => 'audio tidak keluar', 'expectedCodes' => ['audio_hilang'], 'expectedDiagnosis' => ['audio', 'speaker', 'microphone', 'mikrofon']],
    ['input' => 'mikrofon tidak berfungsi', 'expectedCodes' => ['mikrofon_tidak_berfungsi'], 'expectedDiagnosis' => ['audio', 'speaker', 'microphone', 'mikrofon']],
    ['input' => 'mic tidak terdeteksi', 'expectedCodes' => ['mikrofon_tidak_terdeteksi'], 'expectedDiagnosis' => ['audio', 'speaker', 'microphone', 'mikrofon']],
    ['input' => 'mikrofon noise', 'expectedCodes' => ['mikrofon_noise'], 'expectedDiagnosis' => ['audio', 'speaker', 'microphone', 'mikrofon']],

    // BATERAI & DAYA
    ['input' => 'baterai cepat habis', 'expectedCodes' => ['baterai_cepat_habis'], 'expectedDiagnosis' => ['baterai', 'charger', 'daya', 'power']],
    ['input' => 'tidak bisa ngecas', 'expectedCodes' => ['tidak_ngecas'], 'expectedDiagnosis' => ['baterai', 'charger', 'daya', 'power']],
    ['input' => 'charger tidak terdeteksi', 'expectedCodes' => ['charger_tidak_terdeteksi'], 'expectedDiagnosis' => ['baterai', 'charger', 'daya', 'power']],
    ['input' => 'laptop mati saat charger dicabut', 'expectedCodes' => ['mati_saat_charger_dicabut'], 'expectedDiagnosis' => ['baterai', 'charger', 'daya', 'power']],
    ['input' => 'baterai kembung', 'expectedCodes' => ['baterai_kembung'], 'expectedDiagnosis' => ['baterai', 'charger', 'daya', 'power']],

    // STORAGE
    ['input' => 'SSD tidak terdeteksi', 'expectedCodes' => ['ssd_tidak_terdeteksi'], 'expectedDiagnosis' => ['ssd', 'storage', 'harddisk', 'hdd']],
    ['input' => 'NVMe tidak terbaca', 'expectedCodes' => ['ssd_tidak_terdeteksi'], 'expectedDiagnosis' => ['ssd', 'storage', 'harddisk', 'hdd']],
    ['input' => 'HDD bunyi klik', 'expectedCodes' => ['bunyi_klik_hdd'], 'expectedDiagnosis' => ['hdd', 'harddisk', 'storage', 'disk']],
    ['input' => 'harddisk bunyi klik', 'expectedCodes' => ['bunyi_klik_hdd'], 'expectedDiagnosis' => ['hdd', 'harddisk', 'storage', 'disk']],

    // BOOT & SISTEM
    ['input' => 'boot loop', 'expectedCodes' => ['boot_loop'], 'expectedDiagnosis' => ['boot', 'restart', 'bios', 'sistem']],
    ['input' => 'laptop restart terus', 'expectedCodes' => ['restart_sendiri'], 'expectedDiagnosis' => ['boot', 'restart', 'bios', 'sistem']],
    ['input' => 'blue screen', 'expectedCodes' => ['bluescreen'], 'expectedDiagnosis' => ['blue', 'bsod', 'layar', 'sistem']],
    ['input' => 'BSOD', 'expectedCodes' => ['bluescreen'], 'expectedDiagnosis' => ['blue', 'bsod', 'layar', 'sistem']],
    ['input' => 'tidak bisa booting', 'expectedCodes' => ['tidak_bisa_booting'], 'expectedDiagnosis' => ['boot', 'restart', 'bios', 'sistem']],

    // KEYBOARD
    ['input' => 'keyboard rusak', 'expectedCodes' => ['tombol_tidak_respon'], 'expectedDiagnosis' => ['keyboard', 'tombol', 'input']],
    ['input' => 'keyboard tidak berfungsi', 'expectedCodes' => ['tombol_tidak_respon'], 'expectedDiagnosis' => ['keyboard', 'tombol', 'input']],
    ['input' => 'keyboard mati', 'expectedCodes' => ['tombol_tidak_respon'], 'expectedDiagnosis' => ['keyboard', 'tombol', 'input']],
    ['input' => 'keyboard mengetik sendiri', 'expectedCodes' => ['ghosting_key'], 'expectedDiagnosis' => ['keyboard', 'ghost']],
    ['input' => 'tombol keyboard tidak berfungsi', 'expectedCodes' => ['tombol_tidak_respon'], 'expectedDiagnosis' => ['keyboard', 'tombol', 'input']],

    // TOUCHPAD
    ['input' => 'touchpad rusak', 'expectedCodes' => ['touchpad_tidak_respon'], 'expectedDiagnosis' => ['touchpad', 'input']],
    ['input' => 'touchpad tidak berfungsi', 'expectedCodes' => ['touchpad_tidak_respon'], 'expectedDiagnosis' => ['touchpad', 'input']],
    ['input' => 'cursor tidak bergerak', 'expectedCodes' => ['touchpad_tidak_respon'], 'expectedDiagnosis' => ['touchpad', 'input']],
    ['input' => 'touchpad mati', 'expectedCodes' => ['touchpad_tidak_respon'], 'expectedDiagnosis' => ['touchpad', 'input']],

    // PENDINGIN
    ['input' => 'laptop cepat panas', 'expectedCodes' => ['cepat_panas'], 'expectedDiagnosis' => ['panas', 'kipas', 'pendingin']],
    ['input' => 'kipas berisik', 'expectedCodes' => ['kipas_berisik'], 'expectedDiagnosis' => ['panas', 'kipas', 'pendingin']],
    ['input' => 'laptop mati saat main game', 'expectedCodes' => ['mati_saat_beban_berat'], 'expectedDiagnosis' => ['panas', 'kipas', 'pendingin', 'game']],
    ['input' => 'laptop mati saat render', 'expectedCodes' => ['mati_saat_beban_berat'], 'expectedDiagnosis' => ['panas', 'kipas', 'pendingin', 'render']],
];

$results = [];

foreach ($testCases as $case) {
    $input = $case['input'];
    $expectedCodes = $case['expectedCodes'];
    $expectedDiagnosisPatterns = $case['expectedDiagnosis'];

    $foundCodes = $nlp->extractCodesFromText($input);
    $gejalas = $nlp->resolveGejalas($input, [], 'fallback');
    $gejalaCodes = $gejalas->pluck('deskripsi')->all();
    sort($gejalaCodes);

    $analysis = $diagnosisService->diagnoseFromGejalas($gejalas)['analisis'];
    $diagnosis = $analysis['kerusakan'];
    $diagnosisName = $diagnosis ? (string) $diagnosis->nama : null;
    $ruleCode = $analysis['rule'] ? (string) $analysis['rule']->kode : null;

    $codesPass = empty(array_diff($expectedCodes, $gejalaCodes));
    $codesStatus = $codesPass ? 'PASS' : 'FAIL';

    $diagnosisPass = false;
    if ($diagnosisName !== null) {
        foreach ($expectedDiagnosisPatterns as $pattern) {
            if (stripos($diagnosisName, $pattern) !== false) {
                $diagnosisPass = true;
                break;
            }
        }
    }

    $diagnosisStatus = $diagnosisPass ? 'PASS' : 'FAIL';
    $overallStatus = $codesPass && $diagnosisPass ? 'PASS' : 'FAIL';

    $results[] = [
        'input' => $input,
        'detected' => implode(', ', $gejalaCodes) ?: '-',
        'expected' => implode(', ', $expectedCodes),
        'diagnosis' => $diagnosisName ?: 'null',
        'rule' => $ruleCode ?: 'null',
        'status' => $overallStatus,
        'notes' => trim(implode(' | ', array_filter([
            $codesStatus === 'FAIL' ? 'NLP FAIL' : null,
            $diagnosisStatus === 'FAIL' ? 'DIAG FAIL' : null,
        ]))),
    ];
}

$headers = [
    'input' => 'Input',
    'detected' => 'Detected Gejala',
    'expected' => 'Expected Kod',
    'diagnosis' => 'Diagnosis',
    'rule' => 'Rule',
    'status' => 'Status',
    'notes' => 'Notes',
];

$widths = [];
foreach ($headers as $key => $title) {
    $widths[$key] = mb_strlen($title);
}

foreach ($results as $row) {
    foreach ($row as $key => $value) {
        if (!isset($widths[$key])) {
            continue;
        }
        $widths[$key] = max($widths[$key], mb_strlen($value));
    }
}

$format = array_map(fn ($width) => '%-' . ($width + 2) . 's', $widths);
$lineFormat = implode('', $format) . PHP_EOL;

printf($lineFormat, ...array_values($headers));
printf(str_repeat('-', array_sum($widths) + count($widths) * 2) . PHP_EOL);

$passCount = 0;
$failCount = 0;
foreach ($results as $row) {
    printf($lineFormat, ...array_values($row));
    if ($row['status'] === 'PASS') {
        $passCount++;
    } else {
        $failCount++;
    }
}

printf(PHP_EOL . "Summary: %d PASS, %d FAIL\n", $passCount, $failCount);

if ($failCount > 0) {
    printf("\nDetail failures:\n");
    foreach ($results as $row) {
        if ($row['status'] === 'FAIL') {
            printf("- %s => detected=[%s], diagnosis=[%s], notes=%s\n", $row['input'], $row['detected'], $row['diagnosis'], $row['notes'] ?: 'none');
        }
    }
}
