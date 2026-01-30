@extends('layouts.mahasiswa')

@section('title', 'Form Pengajuan Surat Tugas Akhir')
@section('roleName','Mahasiswa')

@section('menu')
<li><a href="{{ route('mahasiswa.dashboard') }}"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a></li>
<li class="active"><a href="{{ route('mahasiswa.form') }}"><i class="fa-solid fa-file-pen"></i> <span>Form Pengajuan</span></a></li>
<li><a href="{{ route('mahasiswa.riwayat') }}"><i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat</span></a></li>
<li><a href="{{ route('mahasiswa.tracking') }}"><i class="fa-solid fa-magnifying-glass-location"></i> <span>Tracking</span></a></li>
<li><a href="{{ route('mahasiswa.profil') }}"><i class="fa-solid fa-user"></i> <span>Profil</span></a></li>
@endsection

@section('content')
<div style="display:grid;grid-template-columns: 2fr 1fr;gap:18px">
  <div class="card">
    <h3 style="margin-bottom:12px">Form Pengajuan Surat Tugas Akhir</h3>

    @if(session('success'))
      <div style="background:#dcfce7;padding:12px;border-radius:10px;margin-bottom:12px;color:#065f46;font-weight:600;">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div style="background:#fdecea;padding:12px;border-radius:10px;margin-bottom:12px;color:#7f1d1d;font-weight:600;">
        {{ session('error') }}
      </div>
    @endif

    <form id="pengajuanForm" action="{{ route('mahasiswa.submit') }}" method="POST">
      @csrf

      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px">
        <div>
          <label style="font-weight:600;color:#6b7280">Nama</label>
          <input type="text" class="card" value="{{ $mahasiswa->nama }}" readonly style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(0,0,0,0.04)">
        </div>
        <div>
          <label style="font-weight:600;color:#6b7280">NIM</label>
          <input type="text" class="card" value="{{ $mahasiswa->nim }}" readonly style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(0,0,0,0.04)">
        </div>

        <div>
          <label style="font-weight:600;color:#6b7280">Program Studi</label>
          <input type="text" class="card" value="{{ $mahasiswa->prodi->nama_prodi ?? '-' }}" readonly style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(0,0,0,0.04)">
        </div>
      </div>

      <hr style="margin:16px 0;border:none;border-top:1px solid rgba(0,0,0,0.04)">

      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px">
        <div>
          <label style="font-weight:600;color:#6b7280">Nama Perusahaan</label>
          <input type="text" name="nama_perusahaan" class="card" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(0,0,0,0.04)">
        </div>
        <div>
          <label style="font-weight:600;color:#6b7280">Alamat Perusahaan</label>
          <input type="text" name="alamat_perusahaan" class="card" required style="width:100%;padding:10px;border-radius:8px;border:1px solid rgba(0,0,0,0.04)">
        </div>
      </div>

      <div style="margin-top:16px">
        <label style="font-weight:600;color:#6b7280">Tambahkan Anggota (opsional)</label>
        <div id="anggota-wrapper"></div>
        <button type="button" class="card" id="tambah-anggota" style="margin-top:10px;display:inline-flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;cursor:pointer;">
          <i class="fa-solid fa-plus"></i> Tambah Anggota
        </button>
      </div>

      <div style="margin-top:18px;display:flex;gap:12px">
        <button type="submit" class="card" style="background:linear-gradient(90deg,var(--primary),#00b4db);color:#fff;padding:10px 16px;border-radius:10px;border:none;cursor:pointer;font-weight:700">
          <i class="fa-solid fa-paper-plane"></i> Kirim Pengajuan
        </button>
        <a href="{{ route('mahasiswa.dashboard') }}" class="card" style="padding:10px 14px;border-radius:10px;text-decoration:none;">Batal</a>
      </div>
    </form>
  </div>

  <aside class="card" style="height:max-content">
    <h4 style="margin-bottom:8px">Petunjuk Singkat</h4>
    <p style="color:#6b7280;margin-bottom:12px">Isi data perusahaan dengan lengkap. Jika menambahkan anggota, pastikan NIM belum dipakai di pengajuan lain.</p>
    <h5 style="margin-bottom:6px">Kontak Bantuan</h5>
    <p style="color:#6b7280">Butuh bantuan? Hubungi admin sistem (email kampus).</p>
  </aside>
</div>

<script>
const prodis = @json($prodis ?? []);
const mahasiswaAllRaw = @json($mahasiswas ?? []);
const mahasiswaDiajukan = @json($mahasiswas_diajukan ?? []);

const mahasiswaAll = (mahasiswaAllRaw || []).map(m => ({
    id: m.id,
    nama: m.nama,
    nim: m.nim,
    prodi_id: m.prodi_id,
    nama_prodi: m.prodi ? m.prodi.nama_prodi : ''
}));

document.getElementById('tambah-anggota')?.addEventListener('click', function(){
  const wrapper = document.getElementById('anggota-wrapper');
  const prodiOptions = (prodis || []).map(p => `<option value="${p.id}">${p.nama_prodi}</option>`).join('');
  const html = `
    <div class="card" style="margin-top:10px;padding:12px">
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr 40px;gap:10px">
        <select name="anggota[][prodi_id]" class="prodi-select" required style="padding:8px;border-radius:8px">
          <option value="">Pilih Prodi</option>${prodiOptions}
        </select>
        <select name="anggota[][id]" class="nama-anggota" required style="padding:8px;border-radius:8px">
          <option value="">Pilih Nama</option>
        </select>
        <input name="anggota[][nim]" class="nim-anggota" readonly style="padding:8px;border-radius:8px" />
        <button type="button" class="remove-anggota" style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;cursor:pointer">x</button>
      </div>
    </div>
  `;
  wrapper.insertAdjacentHTML('beforeend', html);
});

document.addEventListener('change', function(e){
  // Saat prodi dipilih
  if(e.target.classList.contains('prodi-select')){
    const wrap = e.target.closest('.card');
    const namaSelect = wrap.querySelector('.nama-anggota');
    const nimInput = wrap.querySelector('.nim-anggota');
    const filtered = mahasiswaAll.filter(m => m.prodi_id == e.target.value);
    namaSelect.innerHTML = '<option value="">Pilih Nama</option>';
    nimInput.value = '';

    filtered.forEach(m => {
      if(!mahasiswaDiajukan.includes(m.nama)){
        const opt = document.createElement('option');
        opt.value = m.id; // kirim ID mahasiswa!
        opt.textContent = m.nama;
        opt.dataset.nim = m.nim;
        namaSelect.appendChild(opt);
      }
    });
  }

  // Saat nama anggota dipilih
  if(e.target.classList.contains('nama-anggota')){
    const selected = e.target.selectedOptions[0];
    const wrap = e.target.closest('.card');
    const nimInput = wrap.querySelector('.nim-anggota');
    nimInput.value = selected?.dataset?.nim || '';

    // duplikat nama dihapus
    const allNames = Array.from(document.querySelectorAll('.nama-anggota')).map(n => n.value);
    if(allNames.filter(n => n === e.target.value).length > 1){
      alert(`⚠️ ${selected.textContent} sudah dipilih di form ini!`);
      e.target.value = '';
      nimInput.value = '';
    }
  }
});

document.addEventListener('click', function(e){
  if(e.target.classList.contains('remove-anggota')){
    e.target.closest('.card').remove();
  }
});
</script>
@endsection
