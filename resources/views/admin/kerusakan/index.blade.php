@extends('layouts.app')

@section('title', 'Kelola Kerusakan - Sistem Pakar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0" style="color: #1a1a1a; font-weight: 700;"><span style="display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:7px;background:#1a1a1a;color:#fff;font-size:.62rem;font-weight:700;letter-spacing:.3px;margin-right:.45rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M14.5 6.5l3 3"></path><path d="M5 19l5.3-1.2 8-8-4.1-4.1-8 8L5 19z"></path></svg></span>Kelola Kerusakan</h2>
        <small style="color: #666666;">Total: {{ $kerusakans->total() }} kerusakan</small>
    </div>
    <a href="/admin/kerusakan/create" class="btn" style="background-color: #1a1a1a; color: white; border: none;">+ Tambah Kerusakan</a>
</div>

<div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background-color: #f5f5f5; border-bottom: 2px solid #e0e0e0;">
                <tr>
                    <th style="color: #1a1a1a; font-weight: 600;">Kode</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Nama</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Rekomendasi</th>
                    <th style="width: 150px; color: #1a1a1a; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kerusakans as $kerusakan)
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td><strong style="color: #1a1a1a;">{{ $kerusakan->kode }}</strong></td>
                        <td style="color: #1a1a1a;">{{ $kerusakan->nama }}</td>
                        <td style="color: #666666;">{{ Str::limit($kerusakan->rekomendasi, 50) }}</td>
                        <td>
                            <a href="/admin/kerusakan/{{ $kerusakan->id }}/edit" class="btn btn-sm" style="background-color: #ff9800; color: white; border: none;">Edit</a>
                            <form method="POST" action="/admin/kerusakan/{{ $kerusakan->id }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background-color: #f44336; color: white; border: none;" onclick="return confirm('Yakin?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4" style="color: #666666;">Tidak ada data kerusakan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $kerusakans->links() }}
</div>
@endsection


