@extends('layouts.app')

@section('title', 'Kelola Gejala - Sistem Pakar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0;"><span style="display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:7px;background:#1a1a1a;color:#fff;font-size:.62rem;font-weight:700;letter-spacing:.3px;margin-right:.45rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="M14.8 14.8L19 19"></path></svg></span>Kelola Gejala</h2>
        <small style="color: #666666;">Total: {{ $gejalas->total() }} gejala</small>
    </div>
    <a href="/admin/gejala/create" class="btn btn-primary">+ Tambah Gejala</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Deskripsi</th>
                    <th>Pertanyaan</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gejalas as $gejala)
                    <tr>
                        <td><strong>{{ $gejala->kode }}</strong></td>
                        <td>{{ $gejala->deskripsi }}</td>
                        <td>{{ Str::limit($gejala->pertanyaan, 50) }}</td>
                        <td>
                            <a href="/admin/gejala/{{ $gejala->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="/admin/gejala/{{ $gejala->id }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Tidak ada data gejala</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $gejalas->links() }}
</div>
@endsection


