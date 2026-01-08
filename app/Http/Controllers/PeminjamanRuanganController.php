<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanRuangan;
use Illuminate\Http\Request;
use App\Models\Ruangan;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;

class PeminjamanRuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ruangans = Ruangan::with('peminjamanRuangan')->get();

        $ruangans->map(function ($ruangan) {
            $peminjamanAktif = $ruangan->peminjamanRuangan()
                ->where('status_peminjaman', 'Dipinjam')
                ->whereDate('tanggal_pinjam', '<=', now())
                ->where(function ($q) {
                    $q->whereNull('tanggal_kembali')
                    ->orWhereDate('tanggal_kembali', '>=', now());
                })
                ->exists();

            // Tambahkan kolom status manual
            $ruangan->status_ruangan = $peminjamanAktif ? 'Tidak Tersedia' : 'Tersedia';
            return $ruangan;
        });

            return view('user/ruangan/ruangan', compact('ruangans'));
    }

    public function admin()
    {
        $ruangans = Ruangan::with('peminjamanRuangan')->get();

        $ruangans->map(function ($ruangan) {
            $peminjamanAktif = $ruangan->peminjamanRuangan()
                ->where('status_peminjaman', 'Dipinjam')
                ->whereDate('tanggal_pinjam', '<=', now())
                ->where(function ($q) {
                    $q->whereNull('tanggal_kembali')
                    ->orWhereDate('tanggal_kembali', '>=', now());
                })
                ->exists();

            // Tambahkan kolom status manual
            $ruangan->status_ruangan = $peminjamanAktif ? 'Tidak Tersedia' : 'Tersedia';
            return $ruangan;
        });

            return view('admin/ruangan/ruangan', compact('ruangans'));
    }
     public function riwayat()
    {
         $nip = Auth::user()->nip_pegawai;
        
        // Ambil hanya peminjaman yang dibuat oleh pegawai login
        $ruangans = PeminjamanRuangan::where('nip_pegawai', $nip)
        ->with('ruangan')
        ->orderBy('tanggal_pinjam', 'desc')->get();
        
        return view('user/ruangan/riwayat_peminjaman_ruangan', compact('ruangans'));
    }
     public function formulir()
    {
        $ruangans = Ruangan::all();
        $pegawais = Pegawai::all();
        $pegawais_penyetuju = Pegawai::where('role', 'admin')->get();
        return view('user/ruangan/peminjaman_ruangan', compact('ruangans', 'pegawais', 'pegawais_penyetuju'));
    }
    public function pengajuan()
    {
        $user = Auth::guard('pegawai')->user();

        // Cek apakah yang login adalah admin
        if ($user->role !== 'admin') {
            abort(403, 'Akses ditolak: Anda bukan admin');
        }

        $pengajuans = PeminjamanRuangan::with(['pegawai', 'ruangan'])
            ->where('status_persetujuan', 'menunggu')
            ->orderBy('id_peminjaman_ruangan', 'desc')
            ->get();

        return view('admin.ruangan.pengajuan', compact('pengajuans'));
    }
    public function riwayat_pengajuan()
    {
        $user = Auth::guard('pegawai')->user();

        // Cek apakah yang login adalah admin
        if ($user->role !== 'admin') {
            abort(403, 'Akses ditolak: Anda bukan admin');
        }

        $pengajuans = PeminjamanRuangan::with(['pegawai', 'ruangan', 'disetujuiOleh'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('admin.ruangan.riwayat_pengajuan', compact('pengajuans'));
    }
    public function approve($id)
    {
        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $peminjaman->disetujui_oleh = Auth::user()->nip_pegawai;
        $peminjaman->status_peminjaman = 'Dipinjam';
        $peminjaman->status_persetujuan = 'Disetujui';
        $peminjaman->alasan_penolakan = null;
        $peminjaman->save();

        // Redirect ke riwayat pengajuan setelah disetujui
        return redirect()->route('riwayat_pengajuan_ruangan')->with('success', 'Pengajuan telah diterima.');
    }
    public function reject(Request $request, $id)
    {
        $peminjaman = PeminjamanRuangan::findOrFail($id);
        
        // Validasi alasan penolakan
        $request->validate([
            'alasan' => 'required|string|max:255',
        ]);

        // Simpan alasan penolakan
        $peminjaman->disetujui_oleh = Auth::user()->nip_pegawai;
        $peminjaman->status_peminjaman = 'Dikembalikan';
        $peminjaman->status_persetujuan = 'Ditolak';
        $peminjaman->alasan_penolakan = $request->alasan; // Menyimpan alasan penolakan
        $peminjaman->save();

        return redirect()->route('riwayat_pengajuan_ruangan')->with('success', 'Pengajuan telah ditolak.');
    }
        public function getAvailableRuangans(Request $request)
    {
        $tanggal_pinjam = $request->query('tanggal_pinjam');
        $tanggal_kembali = $request->query('tanggal_kembali');

        if (!$tanggal_pinjam || !$tanggal_kembali) {
            return response()->json([]);
        }

        // Cari ruangan yang tidak sedang dipinjam di rentang waktu ini
        $unavailableRuanganIds = PeminjamanRuangan::where(function ($query) use ($tanggal_pinjam, $tanggal_kembali) {
            $query->whereBetween('tanggal_pinjam', [$tanggal_pinjam, $tanggal_kembali])
                ->orWhereBetween('tanggal_kembali', [$tanggal_pinjam, $tanggal_kembali])
                ->orWhere(function ($query) use ($tanggal_pinjam, $tanggal_kembali) {
                    $query->where('tanggal_pinjam', '<=', $tanggal_pinjam)
                        ->where('tanggal_kembali', '>=', $tanggal_kembali);
                });
        })
        ->whereIn('status_persetujuan', ['Disetujui', 'Menunggu'])
        ->pluck('id_ruangan');

        $availableRuangans = Ruangan::whereNotIn('id_ruangan', $unavailableRuanganIds)->get();

        return response()->json($availableRuangans);
    }
    public function riwayatRuangan($id)
    {
        // Ambil data ruangan berdasarkan ID
        $ruangan = Ruangan::findOrFail($id);

        // Ambil riwayat peminjaman ruangan ini yang status persetujuannya 'Disetujui' atau 'Menunggu'
        $riwayatPeminjaman = PeminjamanRuangan::where('id_ruangan', $id)
            ->whereIn('status_persetujuan', ['Disetujui', 'Menunggu']) // Filter status persetujuan
            ->with('pegawai', 'disetujuiOleh')
            ->orderBy('tanggal_pinjam', 'desc') // Urutkan berdasarkan tanggal pinjam terbaru
            ->get();

        // Kirimkan ke view
        return view('user.ruangan.riwayat_ruangan', compact('riwayatPeminjaman', 'ruangan'));
    }

    public function pengembalian()
    {
        $user = Auth::guard('pegawai')->user();

        // Cek admin
        if ($user->role !== 'admin') {
            abort(403, 'Akses ditolak: Anda bukan admin');
        }

        // Ambil data peminjaman dengan status_peminjaman = 'Dipinjam' dan status_persetujuan = 'Disetujui'
        $pengembalians = PeminjamanRuangan::with(['pegawai', 'ruangan'])
            ->where('status_peminjaman', 'Dipinjam')
            ->where('status_persetujuan', 'Disetujui')
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('admin.ruangan.pengembalian', compact('pengembalians'));
    }

    public function detailPengembalian($id)
    {
        $peminjaman = PeminjamanRuangan::with(['pegawai', 'ruangan', 'disetujuiOleh', 'penanggungJawab'])->findOrFail($id);

        return view('admin.ruangan.detail_pengembalian', compact('peminjaman'));
    }

    public function konfirmasiPengembalian($id)
    {
        $peminjaman = PeminjamanRuangan::findOrFail($id);

        $peminjaman->status_peminjaman = 'Dikembalikan';
        // $peminjaman->tanggal_kembali = now(); 
        $peminjaman->save();

        return redirect()->route('pengembalian_ruangan')->with('success', 'Pengembalian ruangan berhasil dikonfirmasi.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          // Validasi form input
        $request->validate([
            'id_ruangan' => 'required|exists:ruangan,id_ruangan',
            'tujuan_peminjaman' => 'required|string|max:255',
            // 'disetujui_oleh' => 'required|exists:pegawai,nip_pegawai',
            'penanggung_jawab' => 'required|string|max:255',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'surat_izin' => 'required|file|mimes:pdf|max:10240',  // Ensure file is a PDF
    ], [
        'surat_izin.mimes' => 'Surat izin harus berupa file PDF.',
        'surat_izin.max' => 'Ukuran file surat izin tidak boleh lebih dari 10MB.'
    ]);
        
        $existingBooking = PeminjamanRuangan::where('id_ruangan', $request->id_ruangan)
            ->where(function ($query) use ($request) {
                $query->whereBetween('tanggal_pinjam', [$request->tanggal_pinjam, $request->tanggal_kembali])
                    ->orWhereBetween('tanggal_kembali', [$request->tanggal_pinjam, $request->tanggal_kembali])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('tanggal_pinjam', '<=', $request->tanggal_pinjam)
                            ->where('tanggal_kembali', '>=', $request->tanggal_kembali);
                    });
            })
            ->whereIn('status_persetujuan', ['Disetujui', 'Menunggu']) // Pastikan status peminjaman adalah "Disetujui" atau "Menunggu"
            ->exists();

        if ($existingBooking) {
            return back()->withErrors(['error' => 'Ruangan ini sudah dipinjam pada tanggal tersebut.'])->withInput();
        }

        // Menyimpan data peminjaman ruangan
        PeminjamanRuangan::create([
            'nip_pegawai' => Auth::user()->nip_pegawai, // Mengambil nip_pegawai yang login
            'id_ruangan' => $request->id_ruangan,
            'tujuan_peminjaman' => $request->tujuan_peminjaman,
            // 'disetujui_oleh' => $request->disetujui_oleh,
            'penanggung_jawab' => $request->penanggung_jawab,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status_peminjaman' => 'Dipinjam',
            'status_persetujuan' => 'Menunggu',
            'surat_izin' => $request->file('surat_izin')->store('surat_izin', 'public'),
        ]);

        return redirect()->route('riwayat_peminjaman_ruangan')->with('success', 'Peminjaman ruangan berhasil dilakukan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $peminjaman = PeminjamanRuangan::with(['pegawai', 'ruangan', 'disetujuiOleh', 'penanggungJawab'])->findOrFail($id);
        return view('admin.ruangan.detail_pengajuan', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
