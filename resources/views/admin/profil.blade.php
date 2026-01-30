@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('roleName', 'Admin Panel')

@section('menu')
    <li><a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a></li>
    <li><a href="{{ route('admin.pengajuan') }}">📥 Kelola Pengajuan</a></li>
    <li><a href="{{ route('admin.profil') }}" class="active">👤 Profil</a></li>
@endsection

@section('content')
<div class="container" style="max-width: 600px;">
    <h2 class="mb-4">Profil Admin</h2>

    <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name" class="form-control"
                    value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control"
                    value="{{ old('email', $user->email) }}" required>
            </div>

            <hr>

            <div class="mb-3">
                <label for="password" class="form-label">Password Baru (opsional)</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak diganti">
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi password baru">
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">💾 Simpan Perubahan</button>
        </form>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">⬅️ Kembali ke Dashboard</a>
</div>
@endsection
