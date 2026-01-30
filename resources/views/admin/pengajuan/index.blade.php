@extends('layouts.admin')

@section('title', 'Kelola Pengajuan')
@section('roleName', 'Admin Panel')

@section('menu')
<li><a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a></li>
<li><a href="{{ route('admin.pengajuan') }}" class="active">📥 Kelola Pengajuan</a></li>
@endsection

@section('content')
<h2 class="mb-3">📋 Daftar Pengajuan</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm p-3 bg-white rounded">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-success text-center">
            <tr>
                <th>Mahasiswa</th>
                <th>Perusahaan</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengajuans as $p)
                <tr>
                    <td>
                        @if($p->mahasiswa)
                            <strong>{{ $p->mahasiswa->nama }}</strong><br>
                            <small>
                                NIM: {{ $p->mahasiswa->nim }} <br>
                                {{ $p->mahasiswa->prodi->nama_prodi ?? '-' }}
                            </small>
                        @else
                            <em>Data mahasiswa tidak ditemukan</em>
                        @endif
                    </td>

                    <td>{{ $p->nama_perusahaan }}</td>

                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}
                    </td>

                    <td class="text-center">
                        @if ($p->status == 'pending')
                            <span class="badge bg-warning text-dark">🕒 Pending</span>
                        @elseif ($p->status == 'disetujui')
                            <span class="badge bg-primary">✅ Disetujui</span>
                        @elseif ($p->status == 'revisi')
                            <span class="badge bg-info text-dark">✏️ Revisi</span>
                        @elseif ($p->status == 'selesai')
                            <span class="badge bg-success">📬 Selesai</span>
                        @else
                            <span class="badge bg-secondary">❔ Tidak diketahui</span>
                        @endif
                    </td>

                    <td class="text-center">
                        {{-- Tombol selalu tampil --}}
                        <a href="{{ route('admin.pengajuan.detail', $p->id) }}" class="btn btn-success btn-sm">🔍 Detail</a>

                        {{-- Jika sudah disetujui/revisi/selesai --}}
                        @if(in_array($p->status, ['disetujui', 'revisi', 'selesai']))
                            <a href="{{ route('admin.pengajuan.preview', $p->id) }}" class="btn btn-info btn-sm">👁 Preview</a>
                            <a href="{{ route('admin.pengajuan.edit', $p->id) }}" class="btn btn-warning btn-sm text-white">✏️ Edit</a>
                        @endif

                        {{-- Tombol hapus selalu tampil --}}
                        <form action="{{ route('admin.pengajuan.delete', $p->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">🗑 Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Tidak ada pengajuan ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
