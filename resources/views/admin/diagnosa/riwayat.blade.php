@extends('layouts.app')

@section('title', 'Riwayat Diagnosa - Sistem Pakar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0" style="color: #1a1a1a; font-weight: 700;"><span style="display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:7px;background:#1a1a1a;color:#fff;font-size:.62rem;font-weight:700;letter-spacing:.3px;margin-right:.45rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v5l3 2"></path></svg></span>Riwayat Diagnosa Seluruh User</h2>
        <small style="color: #666666;">Total: {{ $diagnosas->total() }} diagnosa</small>
    </div>
</div>

<div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background-color: #f5f5f5; border-bottom: 2px solid #e0e0e0;">
                <tr>
                    <th style="width: 50px; color: #1a1a1a; font-weight: 600;">No</th>
                    <th style="color: #1a1a1a; font-weight: 600;">User</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Hasil Diagnosa</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Tanggal</th>
                    <th style="width: 120px; color: #1a1a1a; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($diagnosas as $diagnosa)
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="color: #1a1a1a;">{{ ($diagnosas->currentPage() - 1) * $diagnosas->perPage() + $loop->index + 1 }}</td>
                        <td style="color: #1a1a1a;">{{ $diagnosa->user->name }}</td>
                        <td>
                            @if($diagnosa->kerusakan)
                                <span class="badge" style="background-color: #388e3c; color: white;">{{ $diagnosa->kerusakan->nama }}</span>
                            @else
                                <span class="badge" style="background-color: #ff9800; color: white;">Tidak dapat dipastikan</span>
                            @endif
                        </td>
                        <td style="color: #666666;">{{ $diagnosa->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="/admin/diagnosa/{{ $diagnosa->id }}" class="btn btn-sm" style="background-color: #2196f3; color: white; border: none;">Lihat Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4" style="color: #666666;">Tidak ada data diagnosa</td>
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


