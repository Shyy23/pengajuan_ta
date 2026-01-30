<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas TA</title>
    <style>
        @page {
            margin: 1.8cm 2cm 1.5cm 2cm;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 13pt;
            line-height: 1.4;
        }
        .kop {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid black;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .kop img {
            height: 85px;
        }
        .kop-text {
            text-align: center;
            flex: 1;
        }
        .kop-text h2 {
            margin: 0;
            font-size: 16pt;
        }
        .kop-text h3 {
            margin: 0;
            font-size: 15pt;
        }
        .kop-text p {
            margin: 0;
            font-size: 11pt;
        }
        .judul {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 10px;
        }
        .nomor {
            text-align: center;
            margin-top: -5px;
            margin-bottom: 25px;
        }
        .isi {
            text-align: justify;
        }
        .ttd {
            margin-top: 40px;
            text-align: right;
        }
        .tembusan {
            margin-top: 40px;
            font-size: 11pt;
        }
    </style>
</head>
<body>

    {{-- === KOP SURAT === --}}
    <div class="kop">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo UNJANI">
        <div class="kop-text">
            <h2>UNIVERSITAS JENDERAL ACHMAD YANI</h2>
            <h3>FAKULTAS SAINS DAN INFORMATIKA</h3>
            <p>Jl. Terusan Jenderal Sudirman, Cimahi 40533</p>
            <p>Telp. (022) 6656190 | Website: <i>fsi.unjani.ac.id</i></p>
        </div>
        <img src="{{ public_path('images/fsi.png') }}" alt="Logo FSI">
    </div>

    {{-- === JUDUL DAN NOMOR === --}}
    @php
        $noSurat = str_pad($pengajuan->id, 2, '0', STR_PAD_LEFT);
        $bulan = date('m');
        $tahun = date('Y');
    @endphp

    <p class="judul">SURAT TUGAS</p>
    <p class="nomor">Nomor: B/{{ $noSurat }}/FSI-Unjani/{{ $bulan }}/{{ $tahun }}</p>

    {{-- === ISI SURAT === --}}
    <div class="isi">
        <p>Dekan Fakultas Sains dan Informatika Universitas Jenderal Achmad Yani memberikan tugas kepada:</p>

        <table style="margin-left: 30px; margin-top: 10px;">
            @foreach ($mahasiswas as $index => $mhs)
                <tr>
                    <td style="width: 30px;">{{ $index + 1 }}.</td>
                    <td style="width: 150px;">Nama</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $mhs->nama }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>NIM</td>
                    <td>:</td>
                    <td>{{ $mhs->nim }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Program Studi</td>
                    <td>:</td>
                    <td>{{ $mhs->prodi->nama }}</td>
                </tr>
                <tr><td colspan="4" style="height: 10px;"></td></tr>
            @endforeach
        </table>

        <p>Untuk melaksanakan kegiatan Tugas Akhir sesuai dengan bidang keilmuan masing-masing mahasiswa pada instansi/lembaga terkait. 
        Surat tugas ini berlaku sejak tanggal surat ini dikeluarkan sampai dengan kegiatan Tugas Akhir selesai dilaksanakan.</p>

        <p>Demikian surat tugas ini dibuat untuk digunakan sebagaimana mestinya.</p>
    </div>

    {{-- === TTD === --}}
    <div class="ttd">
        <p>Cimahi, {{ $tanggal }}</p>
        <p><b>Dekan Fakultas Sains dan Informatika</b></p>
        <br><br><br>
        <p><b><u>Dr. Arie Nugraha, S.Si., M.Kom.</u></b><br>
        NID. 1107059502</p>
    </div>

    {{-- === TEMBUSAN === --}}
    <div class="tembusan">
        <b>Tembusan:</b><br>
        Dekan Fakultas Sains dan Informatika UNJANI (sebagai laporan)
    </div>

</body>
</html>
