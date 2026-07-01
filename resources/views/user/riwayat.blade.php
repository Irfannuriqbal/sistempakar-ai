@extends('layouts.app')

@section('title', 'Riwayat Diagnosa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📚 Riwayat Diagnosa Anda</h2>
    <a href="/user/diagnosa" class="btn btn-primary">+ Diagnosa Baru</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Hasil Diagnosis</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($diagnosas as $diagnosa)
                    <tr>
                        <td>{{ ($diagnosas->currentPage() - 1) * $diagnosas->perPage() + $loop->index + 1 }}</td>
                        <td>
                            @if($diagnosa->kerusakan)
                                <span class="badge bg-success">{{ $diagnosa->kerusakan->nama }}</span>
                            @else
                                <span class="badge bg-warning">Tidak dapat dipastikan</span>
                            @endif
                        </td>
                        <td>{{ $diagnosa->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="/user/hasil/{{ $diagnosa->id }}" class="btn btn-sm btn-info text-white">Lihat Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">Anda belum melakukan diagnosa</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $diagnosas->links() }}
</div>
@endsection
