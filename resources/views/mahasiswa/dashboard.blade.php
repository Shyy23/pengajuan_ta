@extends('layouts.mahasiswa')

@section('title','Dashboard Mahasiswa')
@section('roleName','Mahasiswa')

@section('menu')
<li><a href="{{ route('mahasiswa.dashboard') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a></li>
<li><a href="{{ route('mahasiswa.form') }}"><i class="fa-solid fa-file-pen"></i> <span>Form Pengajuan</span></a></li>
<li><a href="{{ route('mahasiswa.riwayat') }}"><i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat</span></a></li>
<li><a href="{{ route('mahasiswa.tracking') }}"><i class="fa-solid fa-magnifying-glass-location"></i> <span>Tracking</span></a></li>
<li><a href="{{ route('mahasiswa.profil') }}"><i class="fa-solid fa-user"></i> <span>Profil</span></a></li>
@endsection

@section('content')
<div class="grid" style="display:grid;grid-template-columns:repeat(12,1fr);gap:18px;">
  <div style="grid-column:span 4" class="card">
    <div style="font-size:13px;color:#6b7280;font-weight:600;margin-bottom:8px">Total Pengajuan</div>
    <div style="font-size:26px;font-weight:800;color:var(--primary)">{{ $pengajuans->count() }}</div>
  </div>

  <div style="grid-column:span 4" class="card">
    <div style="font-size:13px;color:#6b7280;font-weight:600;margin-bottom:8px">Menunggu</div>
    <div style="font-size:26px;font-weight:800;color:var(--primary)">{{ $pengajuans->where('status','pending')->count() }}</div>
  </div>

  <div style="grid-column:span 4" class="card">
    <div style="font-size:13px;color:#6b7280;font-weight:600;margin-bottom:8px">Selesai</div>
    <div style="font-size:26px;font-weight:800;color:var(--primary)">{{ $pengajuans->where('status','selesai')->count() }}</div>
  </div>

  <div style="grid-column:span 8" class="card">
    <h3 style="margin:0 0 12px 0">Riwayat Terbaru</h3>
    <div style="overflow:auto">
      <table style="width:100%;border-collapse:collapse">
        <thead>
          <tr>
            <th style="padding:10px 12px;text-align:left;color:var(--primary);font-weight:700">No</th>
            <th style="padding:10px 12px;text-align:left;color:var(--primary);font-weight:700">Perusahaan</th>
            <th style="padding:10px 12px;text-align:left;color:var(--primary);font-weight:700">Tanggal</th>
            <th style="padding:10px 12px;text-align:left;color:var(--primary);font-weight:700">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pengajuans->take(6) as $i => $p)
            <tr style="border-top:1px solid rgba(0,0,0,0.04)">
              <td style="padding:10px 12px">{{ $i+1 }}</td>
              <td style="padding:10px 12px">{{ $p->nama_perusahaan }}</td>
              <td style="padding:10px 12px">{{ $p->created_at->format('d-m-Y') }}</td>
              <td style="padding:10px 12px">{{ ucfirst($p->status) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div style="grid-column:span 4" class="card">
    <h4 style="margin-bottom:12px">Quick Links</h4>
    <div style="display:flex;flex-direction:column;gap:10px">
      <a class="card" href="{{ route('mahasiswa.form') }}" style="display:inline-flex;align-items:center;gap:10px;background:linear-gradient(90deg,var(--primary),#00b4db);color:#fff;border-radius:10px;padding:10px 14px;font-weight:700;text-decoration:none;">
        <i class="fa-solid fa-file-pen"></i> Buat Pengajuan
      </a>
      <a class="card" href="{{ route('mahasiswa.riwayat') }}" style="display:inline-flex;align-items:center;gap:10px;border-radius:10px;padding:10px 14px;text-decoration:none;">
        <i class="fa-solid fa-clock-rotate-left"></i> Lihat Riwayat
      </a>
      <a class="card" href="{{ route('mahasiswa.tracking') }}" style="display:inline-flex;align-items:center;gap:10px;border-radius:10px;padding:10px 14px;text-decoration:none;">
        <i class="fa-solid fa-magnifying-glass-location"></i> Tracking
      </a>
    </div>
  </div>
</div>
@endsection
