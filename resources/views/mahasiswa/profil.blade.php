@extends('layouts.mahasiswa')

@section('title', 'Profil Mahasiswa')
@section('roleName','Mahasiswa')

@section('menu')
<li><a href="{{ route('mahasiswa.dashboard') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a></li>
<li><a href="{{ route('mahasiswa.form') }}"><i class="fa-solid fa-file-pen"></i> <span>Form Pengajuan</span></a></li>
<li><a href="{{ route('mahasiswa.riwayat') }}"><i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat</span></a></li>
<li><a href="{{ route('mahasiswa.tracking') }}"><i class="fa-solid fa-magnifying-glass-location"></i> <span>Tracking</span></a></li>
<li class="active"><a href="{{ route('mahasiswa.profil') }}"><i class="fa-solid fa-user"></i> <span>Profil</span></a></li>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">

  {{-- KIRI: Info Profil --}}
  <div class="card p-3">
    <h3 style="margin-bottom:12px">Profil Mahasiswa</h3>
    <p><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
    <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
    <p><strong>Prodi:</strong> {{ $mahasiswa->prodi->nama_prodi ?? '-' }}</p>

    @if ($mahasiswa->foto)
      <p><strong>Foto:</strong></p>
      <img src="{{ asset('storage/' . $mahasiswa->foto) }}" alt="Foto Mahasiswa"
           style="width:120px;height:120px;object-fit:cover;border-radius:8px;">
    @else
      <p><strong>Foto:</strong> <span style="color:#9ca3af;">Belum diunggah</span></p>
    @endif

    <div style="margin-top:12px">
      <a href="{{ route('mahasiswa.dashboard') }}"
         style="padding:8px 12px;border-radius:8px;border:1px solid rgba(0,0,0,0.06);text-decoration:none;display:inline-block">
         Kembali
      </a>
    </div>
  </div>

  {{-- KANAN: Form Edit --}}
  <div class="card p-3">
    <h3 style="margin-bottom:12px">Edit Profil</h3>

    @if(session('success'))
      <div style="background:#dcfce7;padding:10px;border-radius:6px;color:#166534;margin-bottom:10px;">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('mahasiswa.profil.update') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div style="margin-bottom:10px;">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required
               style="width:100%;padding:8px;border:1px solid #d1d5db;border-radius:6px;">
      </div>

      <div style="margin-bottom:10px;">
        <label>Foto Profil (opsional)</label>
        <input type="file" name="foto" accept="image/*" style="width:100%;">
      </div>

      <div style="margin-bottom:10px;">
        <label>Password Baru (opsional)</label>
        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
               style="width:100%;padding:8px;border:1px solid #d1d5db;border-radius:6px;">
      </div>

      <div style="margin-bottom:10px;">
        <label>Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
               style="width:100%;padding:8px;border:1px solid #d1d5db;border-radius:6px;">
      </div>

      <button type="submit"
              style="background:#2563eb;color:white;padding:8px 14px;border:none;border-radius:6px;cursor:pointer;">
        Simpan Perubahan
      </button>
    </form>
  </div>
</div>
@endsection
