@extends('layouts.app')

@section('title', 'Riwayat Chatbot')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>📜 Riwayat Chatbot AI</h2>
        <p class="text-muted mb-0">Riwayat hasil diagnosis yang dihasilkan oleh chatbot percakapan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/user/chatbot" class="btn btn-outline-primary">Kembali ke Chatbot</a>
        <a href="/user/riwayat" class="btn btn-primary">Riwayat Diagnosa Manual</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Keluhan</th>
                    <th>Gejala Terdeteksi</th>
                    <th>Hasil Diagnosa</th>
                    <th>Keyakinan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chatbotDiagnoses as $item)
                    <tr>
                        <td>{{ ($chatbotDiagnoses->currentPage() - 1) * $chatbotDiagnoses->perPage() + $loop->index + 1 }}</td>
                        <td class="text-break" style="max-width: 250px;">{{ $item->keluhan_asli }}</td>
                        <td class="text-break" style="max-width: 250px;">
                            @if(is_array($item->gejala_terdeteksi) && count($item->gejala_terdeteksi))
                                <ul class="mb-0 ps-3">
                                    @foreach($item->gejala_terdeteksi as $gejala)
                                        <li>{{ $gejala }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><span class="badge bg-success">{{ $item->nama_diagnosa }}</span></td>
                        <td>{{ number_format($item->tingkat_kecocokan, 2) }}%</td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada riwayat chatbot yang tersimpan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $chatbotDiagnoses->links() }}
</div>
@endsection
