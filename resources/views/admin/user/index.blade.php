@extends('layouts.app')

@section('title', 'Kelola User - Sistem Pakar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0" style="color: #1a1a1a; font-weight: 700;"><span style="display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:7px;background:#1a1a1a;color:#fff;font-size:.62rem;font-weight:700;letter-spacing:.3px;margin-right:.45rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><circle cx="12" cy="8" r="3.2"></circle><path d="M5 19c1.3-3.1 4-4.7 7-4.7s5.7 1.6 7 4.7"></path></svg></span>Kelola User</h2>
        <small style="color: #666666;">Total: {{ $users->total() }} user</small>
    </div>
</div>

<div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background-color: #f5f5f5; border-bottom: 2px solid #e0e0e0;">
                <tr>
                    <th style="width: 50px; color: #1a1a1a; font-weight: 600;">No</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Nama</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Email</th>
                    <th style="color: #1a1a1a; font-weight: 600;">Dibuat</th>
                    <th style="width: 100px; color: #1a1a1a; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="color: #1a1a1a;">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->index + 1 }}</td>
                        <td style="color: #1a1a1a;">{{ $user->name }}</td>
                        <td style="color: #666666;">{{ $user->email }}</td>
                        <td style="color: #666666;">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <form method="POST" action="/admin/user/{{ $user->id }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background-color: #f44336; color: white; border: none;" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4" style="color: #666666;">Tidak ada data user</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection


