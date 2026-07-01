<?php

namespace App\Services;

use App\Models\Rule;
use App\Models\Kerusakan;
use App\Models\Gejala;

class BackwardChainingService
{
    /**
     * Melakukan diagnosa berdasarkan gejala yang dipilih user
     * 
     * @param array $gejalaIds Array berisi ID gejala dan jawabannya [gejala_id => true/false]
     * @return object|null Kerusakan yang ditemukan atau null jika tidak ada yang cocok
     */
    public function diagnosa(array $gejalaInput): ?Kerusakan
    {
        $analysis = $this->analyzeDiagnosa($gejalaInput);

        return $analysis['kerusakan'];
    }

    /**
     * Menjalankan analisis diagnosa lengkap beserta rule terbaik yang cocok
     * 
     * @param array $gejalaInput
     * @return array<string, mixed>
     */
    public function analyzeDiagnosa(array $gejalaInput): array
    {
        $rules = Rule::with('gejalas', 'kerusakan')->get();
        $candidates = [];

        foreach ($rules as $rule) {
            if (! $rule instanceof Rule) {
                continue;
            }

            $evaluation = $this->evaluateRule($rule, $gejalaInput);

            if ($evaluation !== null) {
                $candidates[] = $evaluation;
            }
        }

        if (empty($candidates)) {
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

        usort($candidates, function (array $left, array $right) {
            if ($left['score'] === $right['score']) {
                if ($left['matched_count'] === $right['matched_count']) {
                    return $left['total_gejala'] <=> $right['total_gejala'];
                }

                return $right['matched_count'] <=> $left['matched_count'];
            }

            return $right['score'] <=> $left['score'];
        });

        $bestCandidate = $candidates[0];

        $matchPercentage = $bestCandidate['total_gejala'] > 0
            ? round(($bestCandidate['matched_count'] / $bestCandidate['total_gejala']) * 100, 2)
            : 0;

        return [
            'kerusakan' => $bestCandidate['rule']->kerusakan,
            'rule' => $bestCandidate['rule'],
            'matched_count' => $bestCandidate['matched_count'],
            'total_gejala' => $bestCandidate['total_gejala'],
            'score' => $bestCandidate['score'],
            'matched_gejalas' => $bestCandidate['matched_gejalas'],
            'match_percentage' => $matchPercentage,
            'match_reason' => $bestCandidate['rule']->operator === 'OR'
                ? 'Satu gejala yang cocok sudah cukup untuk memenuhi rule ini.'
                : 'Seluruh gejala pada rule ini cocok dengan input pengguna.',
        ];
    }

    /**
     * Evaluasi kecocokan rule terhadap gejala input
     * 
     * @param mixed $rule
     * @param array $gejalaInput
     * @return array<string, mixed>|null
     */
    private function evaluateRule($rule, array $gejalaInput): ?array
    {
        $gejalaRule = $rule->gejalas->pluck('id')->toArray();
        $matchedGejalas = [];
        $matchedCount = 0;
        $totalGejala = count($gejalaRule);

        foreach ($gejalaRule as $gejalaId) {
            if (isset($gejalaInput[$gejalaId]) && $gejalaInput[$gejalaId] === true) {
                $matchedCount++;
                $matchedGejalas[] = $rule->gejalas->firstWhere('id', $gejalaId);
            }
        }

        if ($totalGejala === 0) {
            return null;
        }

        $matched = false;

        if ($rule->operator === 'AND') {
            $matched = $matchedCount === $totalGejala;
        }

        if ($rule->operator === 'OR') {
            $matched = $matchedCount > 0;
        }

        if (! $matched) {
            return null;
        }

        $score = ($matchedCount / $totalGejala) * 100;

        return [
            'rule' => $rule,
            'matched_count' => $matchedCount,
            'total_gejala' => $totalGejala,
            'score' => $score,
            'matched_gejalas' => array_values(array_filter($matchedGejalas)),
        ];
    }

    /**
     * Mendapatkan semua gejala untuk form diagnosa
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllGejalas()
    {
        return Gejala::orderBy('kode')->get();
    }

    /**
     * Mendapatkan gejala beserta detailnya dari diagnosa
     * 
     * @param int $diagnosaId
     * @return array
     */
    public function getDiagnosaDetails(int $diagnosaId)
    {
        $diagnosaDetails = \App\Models\DiagnosaDetail::where('diagnosa_id', $diagnosaId)
            ->with('gejala')
            ->get();

        return $diagnosaDetails->map(function ($detail) {
            return [
                'gejala' => $detail->gejala,
                'jawaban' => $detail->jawaban ? 'Ya' : 'Tidak',
            ];
        })->toArray();
    }
}
