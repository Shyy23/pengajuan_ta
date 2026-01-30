<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pengajuan;
use App\Models\Mahasiswa;
use App\Models\Prodi;

class AdminController extends Controller
{
    // ===================== DASHBOARD =====================
    public function index()
    {
        $user = Auth::user();

        $total     = Pengajuan::count();
        $diajukan  = Pengajuan::where('status', 'diajukan')->count();
        $disetujui = Pengajuan::where('status', 'disetujui')->count();
        $selesai   = Pengajuan::where('status', 'selesai')->count();
        $revisi    = Pengajuan::where('status', 'revisi')->count();
        $ditolak   = Pengajuan::where('status', 'ditolak')->count();

        return view('admin.dashboard', compact(
            'user', 'total', 'diajukan', 'disetujui', 'selesai', 'revisi', 'ditolak'
        ));
    }

    // ===================== MAHASISWA =====================
    public function daftarMahasiswa()
    {
        $mahasiswas = Mahasiswa::with('prodi')->latest()->get();
        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    public function editMahasiswa($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $prodis = Prodi::all();
        return view('admin.mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    public function updateMahasiswa(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'prodi_id' => 'required|exists:prodis,id',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($validated);

        return redirect()->route('admin.mahasiswa')
            ->with('success', '✅ Data mahasiswa berhasil diperbarui!');
    }

    public function hapusMahasiswa($id)
    {
        Mahasiswa::findOrFail($id)->delete();
        return redirect()->route('admin.mahasiswa')
            ->with('success', '🗑️ Data mahasiswa berhasil dihapus!');
    }

    // ===================== PENGAJUAN =====================
    public function kelolaPengajuan()
    {
        $pengajuans = Pengajuan::with(['mahasiswa.prodi', 'mahasiswas.prodi'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function detailPengajuan($id)
    {
        $pengajuan = Pengajuan::with(['mahasiswa.prodi', 'mahasiswas.prodi'])
            ->findOrFail($id);

        $mahasiswas = $pengajuan->mahasiswas;
        if ($pengajuan->mahasiswa && !$mahasiswas->contains('id', $pengajuan->mahasiswa->id)) {
            $mahasiswas->prepend($pengajuan->mahasiswa);
        }

        return view('admin.pengajuan.detail', compact('pengajuan', 'mahasiswas'));
    }

    public function editPengajuan($id)
    {
        $pengajuan = Pengajuan::with(['mahasiswa.prodi', 'mahasiswas.prodi'])
            ->findOrFail($id);

        $mahasiswas = $pengajuan->mahasiswas;
        if ($pengajuan->mahasiswa && !$mahasiswas->contains('id', $pengajuan->mahasiswa->id)) {
            $mahasiswas->prepend($pengajuan->mahasiswa);
        }

        return view('admin.pengajuan.edit', compact('pengajuan', 'mahasiswas'));
    }

    // ===================== GENERATE SURAT (SETUJUI) =====================
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diajukan,revisi,disetujui,selesai,ditolak',
            'catatan_revisi' => 'nullable|string|max:255',
        ]);

        $pengajuan = Pengajuan::with(['mahasiswa.prodi', 'mahasiswas.prodi'])->findOrFail($id);

        // ======== jika disetujui, generate surat ========
        if ($request->status === 'disetujui') {
            $mahasiswas = $pengajuan->mahasiswas;
            if ($pengajuan->mahasiswa && !$mahasiswas->contains('id', $pengajuan->mahasiswa->id)) {
                $mahasiswas->prepend($pengajuan->mahasiswa);
            }

            // ✅ AUTO NOMOR SURAT
            $lastId = Pengajuan::whereNotNull('file_surat')->max('id');
            $nomorUrut = $lastId ? $lastId + 1 : 1;

            // Format nomor surat
            $bulanRomawi = [
                1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'
            ];
            $bulan = $bulanRomawi[now()->format('n')];
            $nomor_surat = "B/" . str_pad($nomorUrut, 2, '0', STR_PAD_LEFT) . "/FSI-Unjani/{$bulan}/" . now()->year;

            // Cek view
            if (!view()->exists('admin.surat.surat_ta')) {
                return back()->with('error', '❌ View surat_ta tidak ditemukan. Pastikan file ada di resources/views/admin/surat/surat_ta.blade.php');
            }

            // Generate PDF
            $fileName = 'surat_TA_' . $pengajuan->id . '.pdf';
            $pdf = Pdf::loadView('admin.surat.surat_ta', [
                'pengajuan' => $pengajuan,
                'mahasiswas' => $mahasiswas,
                'nomor_surat' => $nomor_surat,
                'tanggal' => now()->translatedFormat('d F Y'),
            ])->setPaper('a4');

            Storage::put('public/surat_ta/' . $fileName, $pdf->output());

            $pengajuan->update([
                'file_surat' => 'surat_ta/' . $fileName,
                'status' => 'disetujui',
            ]);

            return redirect()->route('admin.pengajuan.detail', $id)
                ->with('success', '✅ Surat TA berhasil digenerate dengan nomor otomatis dan disetujui!');
        }

        // ======== status lain (revisi/selesai/ditolak) ========
        $pengajuan->update([
            'status' => $request->status,
            'catatan_revisi' => $request->status === 'revisi' ? $request->catatan_revisi : null,
        ]);

        return redirect()->route('admin.pengajuan.detail', $id)
            ->with('success', '✅ Status pengajuan berhasil diperbarui!');
    }

    // ===================== PREVIEW SURAT =====================
    public function previewPengajuan($id)
    {
        $pengajuan = Pengajuan::with(['mahasiswa.prodi', 'mahasiswas.prodi'])->findOrFail($id);

        $mahasiswas = $pengajuan->mahasiswas;
        if ($pengajuan->mahasiswa && !$mahasiswas->contains('id', $pengajuan->mahasiswa->id)) {
            $mahasiswas->prepend($pengajuan->mahasiswa);
        }

        // Nomor otomatis saat preview juga
        $nomor_surat = "B/00/FSI-Unjani/" . now()->format('m') . "/" . now()->year;

        $pdf = Pdf::loadView('admin.surat.surat_ta', [
            'pengajuan' => $pengajuan,
            'mahasiswas' => $mahasiswas,
            'nomor_surat' => $nomor_surat,
            'tanggal' => now()->translatedFormat('d F Y'),
        ])->setPaper('a4');

        return $pdf->stream('preview_surat_ta_' . $pengajuan->id . '.pdf');
    }

    // ===================== PROFIL =====================
    public function profil()
    {
        $user = Auth::user();
        return view('admin.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back()->with('success', '✅ Profil admin berhasil diperbarui!');
    }
}
