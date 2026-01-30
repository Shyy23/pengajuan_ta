<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\Prodi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    // ==============================
    // DASHBOARD MAHASISWA
    // ==============================
    public function index()
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();

        // Ambil semua pengajuan milik mahasiswa utama atau sebagai anggota
        $pengajuans = Pengajuan::where('mahasiswa_id', optional($mahasiswa)->id)
            ->orWhereHas('mahasiswas', function ($q) use ($mahasiswa) {
                $q->where('id', optional($mahasiswa)->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mahasiswa.dashboard', compact('mahasiswa', 'pengajuans'));
    }

    // ==============================
    // FORM PENGAJUAN SURAT
    // ==============================
    public function form()
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->with('prodi')->first();
        $prodis = Prodi::all();

        // Daftar mahasiswa yang belum memiliki pengajuan (bisa jadi anggota)
        $mahasiswas = Mahasiswa::whereNull('pengajuan_id')->with('prodi')->get();

        return view('mahasiswa.form', compact('mahasiswa', 'prodis', 'mahasiswas'));
    }

    // ==============================
    // SIMPAN PENGAJUAN BARU
    // ==============================
    public function submit(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_perusahaan' => 'required|string|max:255',
            'anggota' => 'nullable|array|min:1',
        ]);

        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();

        if (!$mahasiswa) {
            return back()->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        // Cegah pengajuan ganda
        $cekPengajuan = Pengajuan::where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status', ['pending', 'proses', 'diajukan'])
            ->first();

        if ($cekPengajuan) {
            return back()->with('error', 'Kamu sudah memiliki pengajuan yang sedang diproses.');
        }

        // Buat pengajuan baru
        $pengajuan = Pengajuan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'user_id' => $user->id,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat_perusahaan' => $request->alamat_perusahaan,
            'status' => 'diajukan',
        ]);

        // Hubungkan mahasiswa utama dengan pengajuan ini
        $mahasiswa->update(['pengajuan_id' => $pengajuan->id]);

        // Tambahkan anggota
        if ($request->has('anggota')) {
            Mahasiswa::whereIn('id', $request->anggota)
                ->update(['pengajuan_id' => $pengajuan->id]);
        }

        // ✅ Arahkan ke riwayat, bukan detail
        return redirect()->route('mahasiswa.riwayat')->with('success', 'Pengajuan berhasil dibuat!');
    }

    // ==============================
    // RIWAYAT PENGAJUAN
    // ==============================
    public function riwayat()
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();

        $pengajuans = Pengajuan::where('mahasiswa_id', optional($mahasiswa)->id)
            ->orWhereHas('mahasiswas', function ($q) use ($mahasiswa) {
                $q->where('id', optional($mahasiswa)->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mahasiswa.riwayat', compact('pengajuans'));
    }

    // ==============================
    // TRACKING PENGAJUAN
    // ==============================
    public function tracking()
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();
        $pengajuan = Pengajuan::where('mahasiswa_id', optional($mahasiswa)->id)->latest()->first();

        $statusSteps = [
            'diajukan' => ['label' => 'Diajukan', 'icon' => '🕒'],
            'revisi' => ['label' => 'Revisi', 'icon' => '✏️'],
            'disetujui' => ['label' => 'Disetujui', 'icon' => '🟡'],
            'ditandatangani' => ['label' => 'Ditandatangani', 'icon' => '✅'],
            'selesai' => ['label' => 'Selesai', 'icon' => '📬'],
        ];

        return view('mahasiswa.tracking', compact('pengajuan', 'statusSteps'));
    }

    // ==============================
    // DOWNLOAD SURAT
    // ==============================
    public function download($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if (!$pengajuan->file_surat || !Storage::exists('surat/'.$pengajuan->file_surat)) {
            return back()->with('error', 'File surat tidak tersedia.');
        }

        return Storage::download('surat/'.$pengajuan->file_surat, 'Surat_TA_'.$pengajuan->id.'.pdf');
    }

    // ==============================
    // PROFIL
    // ==============================
    public function profil()
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->first();
        return view('mahasiswa.profil', compact('mahasiswa'));
    }

    // ==============================
    // UPDATE PROFIL
    // ==============================
    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $mahasiswa->nama = $request->nama;

        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $path = $request->file('foto')->store('foto_mahasiswa', 'public');
            $mahasiswa->foto = $path;
        }

        $mahasiswa->save();

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ==============================
    // HAPUS PENGAJUAN
    // ==============================
    public function delete($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->delete();

        Mahasiswa::where('pengajuan_id', $id)->update(['pengajuan_id' => null]);

        return back()->with('success', 'Pengajuan berhasil dihapus.');
    }

    // ==============================
    // AJAX - AMBIL MAHASISWA BERDASARKAN PRODI
    // ==============================
    public function getByProdi($id)
    {
        $mahasiswas = Mahasiswa::where('prodi_id', $id)
            ->whereNull('pengajuan_id')
            ->get();

        return response()->json($mahasiswas);
    }
}
