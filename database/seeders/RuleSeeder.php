<?php

namespace Database\Seeders;

use App\Models\Gejala;
use App\Models\Kerusakan;
use App\Models\Rule;
use Illuminate\Database\Seeder;

class RuleSeeder extends Seeder
{
    public function run(): void
    {
        $gejalaIds = Gejala::pluck('id', 'kode')->toArray();
        $kerusakanIds = Kerusakan::pluck('id', 'kode')->toArray();

        $resolveGejalaIds = function (array $codes) use ($gejalaIds): array {
            return array_values(array_filter(array_map(static function (string $kode) use ($gejalaIds) {
                return $gejalaIds[$kode] ?? null;
            }, $codes)));
        };

        $createRule = function (string $kode, string $kerusakanKode, string $operator, array $gejalaCodes) use ($kerusakanIds, $resolveGejalaIds): void {
            $rule = Rule::updateOrCreate([
                'kode' => $kode,
            ], [
                'kerusakan_id' => $kerusakanIds[$kerusakanKode],
                'operator' => $operator,
            ]);

            $rule->gejalas()->sync($resolveGejalaIds($gejalaCodes));
        };

        $createRule('R01', 'K01', 'AND', ['G01', 'G02']);
        $createRule('R02', 'K01', 'OR', ['G03', 'G05', 'G04']);
        $createRule('R03', 'K02', 'AND', ['G06', 'G07']);
        $createRule('R04', 'K02', 'AND', ['G08', 'G07']);
        $createRule('R05', 'K03', 'AND', ['G09', 'G10']);
        $createRule('R06', 'K03', 'AND', ['G11', 'G12']);
        $createRule('R07', 'K04', 'AND', ['G13', 'G14', 'G15']);
        $createRule('R08', 'K04', 'AND', ['G16', 'G15']);
        $createRule('R09', 'K05', 'AND', ['G17']);
        $createRule('R10', 'K05', 'AND', ['G18']);
        $createRule('R11', 'K06', 'AND', ['G19', 'G20']);
        $createRule('R12', 'K07', 'AND', ['G21', 'G22', 'G23']);
        $createRule('R13', 'K07', 'OR', ['G21', 'G22']);
        $createRule('R14', 'K08', 'AND', ['G28', 'G30']);
        $createRule('R15', 'K08', 'OR', ['G28', 'G30']);
        // Port I/O harus muncul hanya jika disertai gejala port/USB tambahan,
        // bukan hanya karena G24 atau G33 saja.
        $createRule('R17', 'K10', 'OR', ['G27']);
        $createRule('R18', 'K11', 'OR', ['G25']);
        $createRule('R19', 'K01', 'OR', ['G29']);
        $createRule('R20', 'K12', 'AND', ['G31', 'G32', 'G33']);
        $createRule('R21', 'K12', 'OR', ['G31', 'G33']);
        $createRule('R22', 'K13', 'AND', ['G34', 'G35', 'G36']);
        $createRule('R23', 'K13', 'OR', ['G34', 'G35', 'G36']);
        $createRule('R24', 'K14', 'AND', ['G37', 'G40']);
        $createRule('R25', 'K14', 'OR', ['G38', 'G39', 'G40']);
        $createRule('R26', 'K15', 'AND', ['G41', 'G42']);
        $createRule('R27', 'K15', 'OR', ['G41', 'G42']);
        $createRule('R28', 'K16', 'AND', ['G43', 'G45']);
        $createRule('R29', 'K16', 'OR', ['G43', 'G45']);
        $createRule('R30', 'K17', 'AND', ['G44', 'G46']);
        $createRule('R31', 'K17', 'OR', ['G44', 'G46']);

        $createRule('R32', 'K18', 'AND', ['G47', 'G48']);
        $createRule('R33', 'K18', 'OR', ['G47', 'G48', 'G49', 'G50']);
        $createRule('R34', 'K19', 'AND', ['G51', 'G52']);
        $createRule('R35', 'K19', 'OR', ['G51', 'G52', 'G53']);
        $createRule('R52', 'K19', 'AND', ['G26', 'G51']);
        $createRule('R53', 'K19', 'AND', ['G26', 'G52']);
        $createRule('R54', 'K19', 'AND', ['G26', 'G53']);
        $createRule('R55', 'K21', 'OR', ['G26']);
        $createRule('R56', 'K22', 'OR', ['G56']);
        $createRule('R36', 'K20', 'AND', ['G54', 'G55']);
        $createRule('R37', 'K20', 'OR', ['G54', 'G55']);

        // Rule tambahan untuk meningkatkan kekuatan diagnosis
        $createRule('R38', 'K05', 'AND', ['G17', 'G18']);
        $createRule('R39', 'K09', 'AND', ['G24', 'G33']);
        $createRule('R40', 'K09', 'AND', ['G24', 'G26']);
        $createRule('R57', 'K09', 'AND', ['G26', 'G33']);
        $createRule('R41', 'K18', 'AND', ['G47', 'G50']);
        $createRule('R42', 'K14', 'AND', ['G37', 'G29']);
        $createRule('R43', 'K15', 'AND', ['G41', 'G40']);

        // Rule tambahan untuk gejala tunggal kuat yang dapat menghasilkan diagnosis
        $createRule('R44', 'K17', 'OR', ['G07']); // baterai cepat habis
        $createRule('R45', 'K06', 'OR', ['G09']); // bluescreen
        $createRule('R46', 'K06', 'OR', ['G10']); // restart sendiri
        $createRule('R47', 'K04', 'OR', ['G16']); // bunyi klik HDD / storage
        $createRule('R48', 'K01', 'OR', ['G01']); // layar gelap
        $createRule('R49', 'K01', 'OR', ['G02']); // backlight mati
        $createRule('R50', 'K03', 'OR', ['G13']); // laptop lambat
        $createRule('R51', 'K03', 'OR', ['G11']); // tidak bisa booting
    }
}
