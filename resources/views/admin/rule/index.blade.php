@extends('layouts.app')

@section('title', 'Kelola Rule - Sistem Pakar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0" style="color: #1a1a1a; font-weight: 700;"><span style="display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:7px;background:#1a1a1a;color:#fff;font-size:.62rem;font-weight:700;letter-spacing:.3px;margin-right:.45rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M8 7h11"></path><path d="M8 12h11"></path><path d="M8 17h11"></path><path d="M4 7h.01"></path><path d="M4 12h.01"></path><path d="M4 17h.01"></path></svg></span>Kelola Rule</h2>
        <small style="color: #666666;">Total: {{ $rules->total() }} rule</small>
    </div>
    <a href="/admin/rule/create" class="btn" style="background-color: #1a1a1a; color: white; border: none;">+ Tambah Rule</a>
</div>

<div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background-color: #f5f5f5; border-bottom: 2px solid #e0e0e0;">
                <tr>
                    <th style="color: #1a1a1a; font-weight: 600;">Kode</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Kerusakan</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Operator</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Gejala</th>
                    <th style="width: 150px; color: #1a1a1a; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rules as $rule)
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td><strong style="color: #1a1a1a;">{{ $rule->kode }}</strong></td>
                        <td style="color: #1a1a1a;">{{ $rule->kerusakan->nama }}</td>
                        <td>
                            <span class="badge" style="background-color: @if($rule->operator === 'AND') #f44336 @else #2196f3 @endif; color: white;">
                                {{ $rule->operator }}
                            </span>
                        </td>
                        <td>
                            @foreach($rule->gejalas as $gejala)
                                <small class="badge" style="background-color: #666666; color: white;">{{ $gejala->kode }}</small>
                            @endforeach
                        </td>
                        <td>
                            <a href="/admin/rule/{{ $rule->id }}/edit" class="btn btn-sm" style="background-color: #ff9800; color: white; border: none;">Edit</a>
                            <form method="POST" action="/admin/rule/{{ $rule->id }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background-color: #f44336; color: white; border: none;" onclick="return confirm('Yakin?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4" style="color: #666666;">Tidak ada data rule</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $rules->links() }}
</div>
@endsection


