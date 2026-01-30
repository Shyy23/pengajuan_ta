@extends('layouts.mahasiswa')

@section('title', 'Tracking Pengajuan')
@section('roleName','Mahasiswa')

@section('menu')
<li><a href="{{ route('mahasiswa.dashboard') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a></li>
<li><a href="{{ route('mahasiswa.form') }}"><i class="fa-solid fa-file-pen"></i> <span>Form Pengajuan</span></a></li>
<li><a href="{{ route('mahasiswa.riwayat') }}"><i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat</span></a></li>
<li class="active"><a href="{{ route('mahasiswa.tracking') }}"><i class="fa-solid fa-magnifying-glass-location"></i> <span>Tracking</span></a></li>
<li><a href="{{ route('mahasiswa.profil') }}"><i class="fa-solid fa-user"></i> <span>Profil</span></a></li>
@endsection

@section('content')
<div class="card">
  <h3 style="margin-bottom:12px"><i class="fa-solid fa-magnifying-glass-location"></i> Tracking Perjalanan Surat</h3>

  @if(!$pengajuan)
    <p style="color:#6b7280">Belum ada pengajuan yang dipilih untuk tracking.</p>
  @else
    <h4 style="margin-top:8px">{{ $pengajuan->nama_perusahaan }} — {{ $pengajuan->created_at->format('d-m-Y') }}</h4>

    <div style="margin-top:18px">
      <ul style="list-style:none;padding-left:0;display:flex;gap:12px;flex-wrap:wrap">
        @foreach($statusSteps as $key => $step)
          @php
            $keys = array_keys($statusSteps);
            $activeIndex = array_search($pengajuan->status, $keys);
            $thisIndex = array_search($key, $keys);
            $isActive = $thisIndex <= $activeIndex;
          @endphp
          <li style="flex:1;min-width:160px">
            <div style="padding:12px;border-radius:12px;background:{{ $isActive ? 'linear-gradient(90deg,var(--primary),#00b4db)' : '#fff' }};color:{{ $isActive ? '#fff' : '#0f172a' }};box-shadow:0 8px 20px rgba(15,23,42,0.06);">
              <div style="font-weight:700">{{ $step['label'] }}</div>
              @if(!empty($step['note']))
                <div style="font-size:13px;margin-top:6px;opacity:0.9">{!! $step['note'] !!}</div>
              @endif
            </div>
          </li>
        @endforeach
      </ul>
    </div>

    <hr style="margin:18px 0">

    <h5>QR Surat</h5>
    @if($pengajuan->qr_file)
      <img src="{{ asset('storage/qr/'.$pengajuan->qr_file) }}" class="img-zoom" style="max-width:220px;border-radius:10px;border:1px solid rgba(0,0,0,0.06);cursor:pointer" alt="QR Surat">
      <p style="color:#6b7280;margin-top:8px">Klik QR untuk memperbesar.</p>
    @else
      <p style="color:#6b7280">QR tidak tersedia</p>
    @endif

    @if($pengajuan->file_surat)
      <div style="margin-top:12px">
        <a href="{{ route('mahasiswa.download', $pengajuan->id) }}" style="padding:10px 14px;border-radius:8px;background:linear-gradient(90deg,var(--primary),#00b4db);color:#fff;text-decoration:none;font-weight:700">Download Surat</a>
      </div>
    @endif
  @endif
</div>

{{-- zoom modal script (kept simple, uses bootstrap modal if available) --}}
<script>
document.addEventListener('click', function(e){
  if(e.target.classList.contains('img-zoom')){
    const src = e.target.getAttribute('src');
    const modalHtml = `
      <div id="__zoomModal" style="position:fixed;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.5);z-index:9999;">
        <div style="width:90%;max-width:720px;background:#fff;border-radius:12px;padding:18px;text-align:center">
          <img src="${src}" style="max-width:100%;height:auto;border-radius:8px" />
          <div style="margin-top:12px">
            <button id="__zoomClose" style="padding:8px 12px;border-radius:8px;border:none;background:#374151;color:#fff;cursor:pointer">Tutup</button>
          </div>
        </div>
      </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    document.getElementById('__zoomClose').addEventListener('click', function(){
      document.getElementById('__zoomModal').remove();
    });
  }
});
</script>
@endsection
