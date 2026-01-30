@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('roleName', 'Admin Panel')

@section('menu')
    <li><a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a></li>
    <li><a href="{{ route('admin.pengajuan') }}">📥 Kelola Pengajuan</a></li>
    <li><a href="#">👤 Profil</a></li>
@endsection

@section('content')
    <h2>Selamat Datang, {{ Auth::user()->name }}</h2>
    <p>Anda login sebagai <strong>Admin</strong></p>

    <div class="cards">
        <div class="card">
            <h3>Total Pengajuan</h3>
            <p>{{ $total }}</p>
        </div>
        <div class="card">
            <h3>Disetujui</h3>
            <p>{{ $disetujui }}</p>
        </div>
        <div class="card">
            <h3>Ditolak</h3>
            <p>{{ $ditolak }}</p>
        </div>
    </div>
@endsection
