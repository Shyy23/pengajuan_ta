@extends('layouts.admin')

@section('title', 'Detail Pengajuan')
@section('roleName', 'Admin Panel')

@section('menu')
<li><a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a></li>
<li><a href="{{ route('admin.pengajuan') }}" class="active">📥 Kelola Pengajuan</a></li>
@endsection

@section('content')
<h2 class="mb-3">📄 Detail Pengajuan</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- ================= DATA MAHASISWA ================= --}}
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-success text-white">
        <strong>👨‍🎓 Data Mahasiswa</strong>
    </div>
    <div class="card-body">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1;
                @endphp

                {{-- Pengaju utama --}}
                @if($pengajuan->mahasiswa)
                    <tr class="table-success">
                        <td>{{ $no++ }}</td>
                        <td>{{ $pengajuan->mahasiswa->nama }}</td>
                        <td>{{ $pengajuan->mahasiswa->nim ?? '-' }}</td>
                        <td>{{ $pengajuan->mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                        <td><span class="badge bg-primary">Pengaju Utama</span></td>
                    </tr>
                @endif

                {{-- Anggota tambahan --}}
                @forelse($pengajuan->mahasiswas->where('id', '!=', optional($pengajuan->mahasiswa)->id) as $anggota)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $anggota->nama }}</td>
                        <td>{{ $anggota->nim ?? '-' }}</td>
                        <td>{{ $anggota->prodi->nama_prodi ?? '-' }}</td>
                        <td><span class="badge bg-success">Anggota</span></td>
                    </tr>
                @empty
                    @if(!$pengajuan->mahasiswa)
                        <tr><td colspan="5"><em>Tidak ada data mahasiswa.</em></td></tr>
                    @endif
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ================= INFORMASI PERUSAHAAN ================= --}}
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-success text-white">
        <strong>🏢 Informasi Perusahaan & Pengajuan</strong>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <label><b>Nama Perusahaan</b></label>
                <p>{{ $pengajuan->nama_perusahaan ?? '-' }}</p>
            </div>
            <div class="col-md-6">
                <label><b>Alamat Perusahaan</b></label>
                <p>{{ $pengajuan->alamat_perusahaan ?? '-' }}</p>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3">
                <label><b>📅 Tanggal Pengajuan</b></label>
                <p>{{ \Carbon\Carbon::parse($pengajuan->created_at)->format('d F Y') }}</p>
            </div>
            <div class="col-md-3">
                <label><b>👤 Diajukan oleh</b></label>
                <p>{{ $pengajuan->mahasiswa->nama ?? '-' }}</p>
            </div>
            <div class="col-md-3">
                <label><b>📌 Status</b></label>
                <p class="fw-bold text-capitalize">{{ $pengajuan->status ?? '-' }}</p>
            </div>
        </div>

        @if($pengajuan->catatan_revisi)
            <div class="alert alert-warning mt-3">
                <strong>Catatan Revisi:</strong> {{ $pengajuan->catatan_revisi }}
            </div>
        @endif
    </div>
</div>

{{-- ================= AKSI ADMIN ================= --}}
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <strong>🛠️ Tindakan Admin</strong>
    </div>
    <div class="card-body text-center">
        <form action="{{ route('admin.pengajuan.update', $pengajuan->id) }}" method="POST" id="revisiForm">
            @csrf
            <button name="status" value="disetujui" class="btn btn-success btn-lg m-2">✅ Setujui Pengajuan</button>
            <button type="button" class="btn btn-warning btn-lg text-white m-2" onclick="showRevisiForm()">✏️ Kembalikan untuk Revisi</button>
        </form>

        <div id="revisiModal" class="mt-4" style="display:none;">
            <textarea name="catatan_revisi" form="revisiForm" rows="3" class="form-control mb-2" placeholder="Tulis alasan revisi..."></textarea>
            <button name="status" value="revisi" form="revisiForm" class="btn btn-warning text-white">Kirim Revisi</button>
            <button type="button" class="btn btn-secondary" onclick="hideRevisiForm()">Batal</button>
        </div>
    </div>
</div>

<script>
function showRevisiForm() {
    document.getElementById('revisiModal').style.display = 'block';
}
function hideRevisiForm() {
    document.getElementById('revisiModal').style.display = 'none';
}
</script>
@endsection
