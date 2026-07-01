<?php

namespace App\Http\Controllers;

use App\Models\ChatbotDiagnosis;
use App\Models\Gejala;
use App\Models\Kerusakan;
use App\Models\Rule;
use App\Models\User;
use App\Models\Diagnosa;
use App\Services\KnowledgeNlpService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // DASHBOARD
    public function dashboard(KnowledgeNlpService $knowledgeNlp)
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalDiagnosa = Diagnosa::count();
        $totalGejala = Gejala::count();
        $totalKerusakan = Kerusakan::count();
        $totalRule = Rule::count();
        $totalChatbotDiagnoses = ChatbotDiagnosis::count();
        $knowledgeSummary = $knowledgeNlp->getKnowledgeSummary();

        return view('admin.dashboard-new', compact(
            'totalUsers',
            'totalDiagnosa',
            'totalGejala',
            'totalKerusakan',
            'totalRule',
            'totalChatbotDiagnoses',
            'knowledgeSummary'
        ));
    }

    // GEJALA
    public function indexGejala()
    {
        $gejalas = Gejala::orderBy('kode')->paginate(10);
        return view('admin.gejala.index', compact('gejalas'));
    }

    public function createGejala()
    {
        return view('admin.gejala.create');
    }

    public function storeGejala(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:gejalas,kode',
            'deskripsi' => 'required|max:50',
            'pertanyaan' => 'required',
        ]);

        Gejala::create($validated);
        return redirect('/admin/gejala')->with('success', 'Gejala berhasil ditambahkan');
    }

    public function editGejala(Gejala $gejala)
    {
        return view('admin.gejala.edit', compact('gejala'));
    }

    public function updateGejala(Request $request, Gejala $gejala)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:gejalas,kode,' . $gejala->id,
            'deskripsi' => 'required|max:50',
            'pertanyaan' => 'required',
        ]);

        $gejala->update($validated);
        return redirect('/admin/gejala')->with('success', 'Gejala berhasil diperbarui');
    }

    public function deleteGejala(Gejala $gejala)
    {
        $gejala->delete();
        return redirect('/admin/gejala')->with('success', 'Gejala berhasil dihapus');
    }

    // KERUSAKAN
    public function indexKerusakan()
    {
        $kerusakans = Kerusakan::orderBy('kode')->paginate(10);
        return view('admin.kerusakan.index', compact('kerusakans'));
    }

    public function createKerusakan()
    {
        return view('admin.kerusakan.create');
    }

    public function storeKerusakan(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:kerusakans,kode',
            'nama' => 'required|max:100',
            'rekomendasi' => 'required',
        ]);

        Kerusakan::create($validated);
        return redirect('/admin/kerusakan')->with('success', 'Kerusakan berhasil ditambahkan');
    }

    public function editKerusakan(Kerusakan $kerusakan)
    {
        return view('admin.kerusakan.edit', compact('kerusakan'));
    }

    public function updateKerusakan(Request $request, Kerusakan $kerusakan)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:kerusakans,kode,' . $kerusakan->id,
            'nama' => 'required|max:100',
            'rekomendasi' => 'required',
        ]);

        $kerusakan->update($validated);
        return redirect('/admin/kerusakan')->with('success', 'Kerusakan berhasil diperbarui');
    }

    public function deleteKerusakan(Kerusakan $kerusakan)
    {
        $kerusakan->delete();
        return redirect('/admin/kerusakan')->with('success', 'Kerusakan berhasil dihapus');
    }

    // RULE
    public function indexRule()
    {
        $rules = Rule::with('kerusakan')->orderBy('kode')->paginate(10);
        return view('admin.rule.index', compact('rules'));
    }

    public function createRule()
    {
        $kerusakans = Kerusakan::all();
        $gejalas = Gejala::all();
        return view('admin.rule.create', compact('kerusakans', 'gejalas'));
    }

    public function storeRule(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:rules,kode',
            'kerusakan_id' => 'required|exists:kerusakans,id',
            'operator' => 'required|in:AND,OR',
            'gejala_ids' => 'required|array|min:1',
            'gejala_ids.*' => 'exists:gejalas,id',
        ]);

        $gejalaIds = $validated['gejala_ids'];
        unset($validated['gejala_ids']);

        $rule = Rule::create($validated);
        $rule->gejalas()->attach($gejalaIds);

        return redirect('/admin/rule')->with('success', 'Rule berhasil ditambahkan');
    }

    public function editRule(Rule $rule)
    {
        $kerusakans = Kerusakan::all();
        $gejalas = Gejala::all();
        $selectedGejalas = $rule->gejalas->pluck('id')->toArray();
        return view('admin.rule.edit', compact('rule', 'kerusakans', 'gejalas', 'selectedGejalas'));
    }

    public function updateRule(Request $request, Rule $rule)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:rules,kode,' . $rule->id,
            'kerusakan_id' => 'required|exists:kerusakans,id',
            'operator' => 'required|in:AND,OR',
            'gejala_ids' => 'required|array|min:1',
            'gejala_ids.*' => 'exists:gejalas,id',
        ]);

        $gejalaIds = $validated['gejala_ids'];
        unset($validated['gejala_ids']);

        $rule->update($validated);
        $rule->gejalas()->sync($gejalaIds);

        return redirect('/admin/rule')->with('success', 'Rule berhasil diperbarui');
    }

    public function deleteRule(Rule $rule)
    {
        $rule->delete();
        return redirect('/admin/rule')->with('success', 'Rule berhasil dihapus');
    }

    // USER MANAGEMENT
    public function indexUser()
    {
        $users = User::where('role', 'user')->paginate(10);
        return view('admin.user.index', compact('users'));
    }

    public function deleteUser(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Tidak bisa menghapus admin');
        }
        $user->delete();
        return redirect('/admin/user')->with('success', 'User berhasil dihapus');
    }

    // RIWAYAT DIAGNOSA
    public function riwayatDiagnosa()
    {
        $diagnosas = Diagnosa::with('user', 'kerusakan')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.diagnosa.riwayat', compact('diagnosas'));
    }

    public function chatbotHistory()
    {
        $chatbotDiagnoses = ChatbotDiagnosis::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalChatbotDiagnoses = ChatbotDiagnosis::count();

        return view('admin.chatbot-history', compact('chatbotDiagnoses', 'totalChatbotDiagnoses'));
    }

    public function detailDiagnosa(Diagnosa $diagnosa)
    {
        $details = $diagnosa->details()->with('gejala')->get();
        return view('admin.diagnosa.detail', compact('diagnosa', 'details'));
    }
}
