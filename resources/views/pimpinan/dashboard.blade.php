@extends('layouts.app')

@section('title', 'Dashboard Pimpinan')
@section('roleName', 'Pimpinan')

@section('menu')
    <li><a href="{{ route('pimpinan.dashboard') }}">🏠 Dashboard</a></li>
    <li><a href="#">📜 Kelola Surat</a></li>
    <li><a href="#">👤 Profil</a></li>
@endsection

@section('content')
    <h2>Selamat datang, {{ $user->name }}</h2>
    <p>Anda login sebagai <strong>Pimpinan</strong>.</p>

    <div class="cards">
        <div class="card">
            <h3>Menunggu Tanda Tangan</h3>
            <p>3</p>
        </div>
        <div class="card">
            <h3>Selesai</h3>
            <p>5</p>
        </div>
    </div>
@endsection
