<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use App\Models\DiagnosaDetail;
use App\Services\BackwardChainingService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected BackwardChainingService $chainingService;

    public function __construct(BackwardChainingService $chainingService)
    {
        $this->chainingService = $chainingService;
    }

    // DASHBOARD
    public function dashboard()
    {
        $totalDiagnosa = auth()->user()->diagnosas()->count();
        $hasilTerakhir = auth()->user()->diagnosas()->with('kerusakan')->latest()->first();

        return view('user.dashboard-new', compact('totalDiagnosa', 'hasilTerakhir'));
    }

    // DIAGNOSA FORM
    public function diagnosaForm()
    {
        $gejalas = $this->chainingService->getAllGejalas();

        $gejalaGroups = $gejalas
            ->groupBy(function ($gejala) {
                return $gejala->kategori ?: 'Lainnya';
            })
            ->sortKeys();

        return view('user.diagnosa-new', [
            'gejalas' => $gejalas,
            'gejalaGroups' => $gejalaGroups,
        ]);
    }

    // PROSES DIAGNOSA
    public function prosesDiagnosa(Request $request)
    {
        // Ambil gejala dari request (format: gejala[id])
        $gejalaArray = $request->input('gejala', []);

        if (empty($gejalaArray)) {
            return redirect('/user/diagnosa')->with('error', 'Pilih minimal satu gejala');
        }

        // Ubah input menjadi format [gejala_id => true/false]
        $gejalaInput = [];
        foreach ($gejalaArray as $gejalaId => $value) {
            $gejalaInput[$gejalaId] = true;
        }

        // Jalankan diagnosa
        $kerusakan = $this->chainingService->diagnosa($gejalaInput);

        // Simpan diagnosa ke database
        $diagnosa = Diagnosa::create([
            'user_id' => auth()->id(),
            'kerusakan_id' => $kerusakan?->id,
        ]);

        // Simpan detail diagnosa (gejala yang dipilih)
        foreach ($gejalaArray as $gejalaId => $value) {
            DiagnosaDetail::create([
                'diagnosa_id' => $diagnosa->id,
                'gejala_id' => (int) $gejalaId,
                'jawaban' => true,
            ]);
        }

        return redirect('/user/hasil/' . $diagnosa->id);
    }

    // HASIL DIAGNOSA
    public function hasilDiagnosa(Diagnosa $diagnosa)
    {
        // Cek hak akses user
        if ($diagnosa->user_id !== auth()->id()) {
            return redirect('/user/dashboard')->with('error', 'Akses ditolak');
        }

        $details = $diagnosa->details()->with('gejala')->get();
        $gejalaInput = [];

        foreach ($details as $detail) {
            if ($detail->jawaban) {
                $gejalaInput[$detail->gejala_id] = true;
            }
        }

        $analisis = $this->chainingService->analyzeDiagnosa($gejalaInput);

        return view('user.hasil-new', compact('diagnosa', 'details', 'analisis'));
    }

    // RIWAYAT DIAGNOSA
    public function riwayatDiagnosa()
    {
        $diagnosas = auth()->user()->diagnosas()->with('kerusakan')->orderBy('created_at', 'desc')->paginate(10);
        return view('user.riwayat', compact('diagnosas'));
    }
}
