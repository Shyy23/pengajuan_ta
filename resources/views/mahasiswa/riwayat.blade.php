@extends('layouts.mahasiswa')

@section('title', 'Riwayat Pengajuan')
@section('roleName', 'Mahasiswa')

@section('menu')
<li><a href="{{ route('mahasiswa.dashboard') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a></li>
<li><a href="{{ route('mahasiswa.form') }}"><i class="fa-solid fa-file-pen"></i> <span>Form Pengajuan</span></a></li>
<li class="active"><a href="{{ route('mahasiswa.riwayat') }}"><i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat</span></a></li>
<li><a href="{{ route('mahasiswa.tracking') }}"><i class="fa-solid fa-magnifying-glass-location"></i> <span>Tracking</span></a></li>
<li><a href="{{ route('mahasiswa.profil') }}"><i class="fa-solid fa-user"></i> <span>Profil</span></a></li>
@endsection

@section('content')
<div class="container">
    <h2 style="font-weight:600; color:#1a1a2e; margin-bottom:20px;">
        <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Pengajuan
    </h2>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div style="background:#d4edda; color:#155724; padding:10px 15px; border-radius:8px; margin-bottom:15px;">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Jika belum ada pengajuan --}}
    @if($pengajuans->count() == 0)
        <p style="color:#6b7280;">Belum ada pengajuan.</p>
    @else
    <table style="width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.05);">
        <thead style="background:#eef3ff;">
            <tr>
                <th style="padding:12px 15px;">No</th>
                <th style="padding:12px 15px;">Perusahaan / Tujuan</th>
                <th style="padding:12px 15px;">Tanggal Pengajuan</th>
                <th style="padding:12px 15px;">Status</th>
                <th style="padding:12px 15px;">QR Surat</th>
                <th style="padding:12px 15px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($pengajuans as $index => $p)
            <tr style="border-top:1px solid #f0f0f0;">
                <td style="padding:12px 15px;">{{ $index + 1 }}</td>
                <td style="padding:12px 15px;">{{ $p->nama_perusahaan }}</td>
                <td style="padding:12px 15px;">{{ $p->created_at->format('d-m-Y') }}</td>
                <td style="padding:12px 15px;">
                    @php
                        $statusBadge = [
                            'diajukan' => "<span style='background:#fff3cd;color:#856404;padding:6px 10px;border-radius:6px;font-weight:500;'><i class='fa-solid fa-hourglass-half'></i> Diajukan</span>",
                            'revisi' => "<span style='background:#f8d7da;color:#721c24;padding:6px 10px;border-radius:6px;font-weight:500;'><i class='fa-solid fa-pen-to-square'></i> Revisi</span>",
                            'disetujui' => "<span style='background:#d1ecf1;color:#0c5460;padding:6px 10px;border-radius:6px;font-weight:500;'><i class='fa-solid fa-clock'></i> Menunggu TTD</span>",
                            'ditandatangani' => "<span style='background:#d4edda;color:#155724;padding:6px 10px;border-radius:6px;font-weight:500;'><i class='fa-solid fa-circle-check'></i> Valid</span>",
                            'selesai' => "<span style='background:#e2e3e5;color:#383d41;padding:6px 10px;border-radius:6px;font-weight:500;'><i class='fa-solid fa-envelope-circle-check'></i> Selesai</span>",
                        ];
                    @endphp
                    {!! $statusBadge[$p->status] ?? '-' !!}
                </td>
                <td style="padding:12px 15px; text-align:center;">
                    @if($p->qr_file)
                        <a href="{{ asset('storage/qr/'.$p->qr_file) }}" target="_blank">
                            <img src="{{ asset('storage/qr/'.$p->qr_file) }}" alt="QR Surat" style="width:60px; height:60px; border-radius:8px; border:1px solid #e0e0e0;">
                        </a>
                    @else
                        <span style="color:#999;">Tidak Ada</span>
                    @endif
                </td>
                <td style="padding:12px 15px; text-align:center;">
                    @if($p->status == 'revisi')
                        <a href="{{ route('mahasiswa.edit', $p->id) }}" style="background:#4a6cf7; color:#fff; padding:6px 12px; border-radius:8px; font-size:13px; font-weight:600; transition:0.3s; text-decoration:none;">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                    @elseif($p->status == 'selesai')
                        <button type="button" data-bs-toggle="modal" data-bs-target="#modalValid{{ $p->id }}" style="background:#28a745; color:#fff; padding:6px 12px; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">
                            <i class="fa-solid fa-circle-check"></i> Valid
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="modalValid{{ $p->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $p->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius:12px;">
                                    <div class="modal-header" style="background:#eef3ff; border-bottom:1px solid #ddd;">
                                        <h5 class="modal-title" id="modalLabel{{ $p->id }}" style="font-weight:600; color:#1a1a2e;">
                                            <i class="fa-solid fa-file-circle-check"></i> Surat Tugas Akhir
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center" style="max-height:400px; overflow-y:auto; padding:25px;">
                                        @if($p->qr_file)
                                            <img src="{{ asset('storage/qr/'.$p->qr_file) }}" alt="QR Surat" class="img-fluid mb-3" style="border-radius:10px; border:1px solid #eee;">
                                        @else
                                            <p>QR Tidak Tersedia</p>
                                        @endif
                                        <div>
                                            <a href="{{ route('mahasiswa.download', $p->id) }}" class="btn btn-success mt-3">
                                                <i class="fa-solid fa-download"></i> Download Surat
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <span style="color:#bbb;">—</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
