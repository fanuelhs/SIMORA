<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanMobil;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanMobilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mobils = Mobil::select('id_mobil','merk','nama')->get();

        foreach ($mobils as $mobil) {
            $peminjamanAktif = $mobil->peminjamanMobil()
                ->where('status_peminjaman', 'Dipinjam')
                ->whereDate('tanggal_pinjam', '<=', now())
                ->where(function ($q) {
                    $q->whereNull('tanggal_kembali')
                    ->orWhereDate('tanggal_kembali', '>=', now());
                })
                ->exists();

            $mobil->status_mobil = $peminjamanAktif ? 'Tidak Tersedia' : 'Tersedia';
        }

            return view('user/mobil/mobil', compact('mobils'));
    }
    public function admin()
    {
        $mobils = Mobil::select('id_mobil','merk','nama')->get();

        foreach ($mobils as $mobil) {
            $peminjamanAktif = $mobil->peminjamanMobil()
                ->where('status_peminjaman', 'Dipinjam')
                ->whereDate('tanggal_pinjam', '<=', now())
                ->where(function ($q) {
                    $q->whereNull('tanggal_kembali')
                    ->orWhereDate('tanggal_kembali', '>=', now());
                })
                ->exists();

            $mobil->status_mobil = $peminjamanAktif ? 'Tidak Tersedia' : 'Tersedia';
        }

            return view('admin/mobil/mobil', compact('mobils'));
    }
    public function riwayat()
    {
        $nip = Auth::user()->nip_pegawai;

        // Ambil hanya peminjaman mobil milik pegawai yang login
        $mobils = PeminjamanMobil::where('nip_pegawai', $nip)
        ->with('mobil')
        ->orderBy('tanggal_pinjam', 'desc')->get();
        
        return view('user/mobil/riwayat_peminjaman_mobil', compact('mobils'));
    }
    public function formulir()
    {
        $mobils = Mobil::all();
        $pegawais = Pegawai::all();
        $pegawais_penyetuju = Pegawai::where('role', 'admin')->get();

        return view('user.mobil.peminjaman_mobil', compact('mobils', 'pegawais', 'pegawais_penyetuju'));
    }
    public function pengajuan()
    {
         $user = Auth::guard('pegawai')->user();

        // Cek apakah yang login adalah admin
        if ($user->role !== 'admin') {
            abort(403, 'Akses ditolak: Anda bukan admin');
        }

        $pengajuans = PeminjamanMobil::with(['pegawai', 'mobil'])
            ->where('status_persetujuan', 'menunggu')
            ->orderBy('id_peminjaman_mobil', 'desc')
            ->get();

        return view('admin.mobil.pengajuan', compact('pengajuans'));
    }
    public function riwayat_pengajuan()
    {
        $user = Auth::guard('pegawai')->user();

        // Cek apakah yang login adalah admin
        if ($user->role !== 'admin') {
            abort(403, 'Akses ditolak: Anda bukan admin');
        }

        $pengajuans = PeminjamanMobil::with(['pegawai', 'mobil', 'disetujuiOleh'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('admin.mobil.riwayat_pengajuan', compact('pengajuans'));
    }
    public function approve(Request $request, $id)
    {
        $peminjaman = PeminjamanMobil::findOrFail($id);
        $peminjaman->disetujui_oleh = Auth::user()->nip_pegawai;
        $peminjaman->status_peminjaman = 'Dipinjam';
        $peminjaman->status_persetujuan = 'Disetujui';
        $peminjaman->alasan_penolakan = null;
        $peminjaman->subsidi_bbm = $request->has('subsidi_bbm') ? 'Ya' : 'Tidak';
        $peminjaman->save();

        // Redirect ke riwayat pengajuan setelah disetujui
        return redirect()->route('riwayat_pengajuan_mobil')->with('success', 'Pengajuan telah diterima.');
    }
    public function reject(Request $request, $id)
    {
        $peminjaman = PeminjamanMobil::findOrFail($id);
        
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

        return redirect()->route('riwayat_pengajuan_mobil')->with('success', 'Pengajuan telah ditolak.');
    }
    public function getAvailableMobils(Request $request)
    {
        $tanggal_pinjam = $request->query('tanggal_pinjam');
        $tanggal_kembali = $request->query('tanggal_kembali');

        if (!$tanggal_pinjam || !$tanggal_kembali) {
            return response()->json([]);
        }

        // Cari mobil yang tidak sedang dipinjam di rentang waktu ini
        $unavailableMobilIds = PeminjamanMobil::where(function ($query) use ($tanggal_pinjam, $tanggal_kembali) {
            $query->whereBetween('tanggal_pinjam', [$tanggal_pinjam, $tanggal_kembali])
                ->orWhereBetween('tanggal_kembali', [$tanggal_pinjam, $tanggal_kembali])
                ->orWhere(function ($query) use ($tanggal_pinjam, $tanggal_kembali) {
                    $query->where('tanggal_pinjam', '<=', $tanggal_pinjam)
                        ->where('tanggal_kembali', '>=', $tanggal_kembali);
                });
        })
        ->whereIn('status_persetujuan', ['Disetujui', 'Menunggu'])
        ->pluck('id_mobil');

        $availableMobils = Mobil::whereNotIn('id_mobil', $unavailableMobilIds)->get();

        return response()->json($availableMobils);
    }
    public function riwayatMobil($id)
    {
        // Ambil data mobil berdasarkan ID
        $mobil = Mobil::findOrFail($id);

        // Ambil riwayat peminjaman mobil ini yang status persetujuannya 'Disetujui' atau 'Menunggu'
        $riwayatPeminjaman = PeminjamanMobil::where('id_mobil', $id)
            ->whereIn('status_persetujuan', ['Disetujui', 'Menunggu']) // Filter status persetujuan
            ->with('pegawai', 'disetujuiOleh')
            ->orderBy('tanggal_pinjam', 'desc') // Urutkan berdasarkan tanggal pinjam terbaru
            ->get();

        // Kirimkan ke view
        return view('user.mobil.riwayat_mobil', compact('riwayatPeminjaman', 'mobil'));
    }

    public function pengembalian()
    {
        $user = Auth::guard('pegawai')->user();

        if ($user->role !== 'admin') {
            abort(403, 'Akses ditolak: Anda bukan admin');
        }

        $pengembalians = PeminjamanMobil::with(['pegawai', 'mobil'])
            ->where('status_peminjaman', 'Dipinjam')
            ->where('status_persetujuan', 'Disetujui')
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('admin.mobil.pengembalian', compact('pengembalians'));
    }

    public function detailPengembalian($id)
    {
        $peminjaman = PeminjamanMobil::with(['pegawai', 'mobil', 'disetujuiOleh', 'penanggungJawab'])
            ->findOrFail($id);

        return view('admin.mobil.detail_pengembalian', compact('peminjaman'));
    }

    public function konfirmasiPengembalian($id)
    {
        $peminjaman = PeminjamanMobil::findOrFail($id);

        $peminjaman->status_peminjaman = 'Dikembalikan';
        // $peminjaman->tanggal_kembali = now(); 
        $peminjaman->save();

        return redirect()->route('pengembalian_mobil')->with('success', 'Pengembalian mobil berhasil dikonfirmasi.');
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
            'id_mobil' => 'required|exists:mobil,id_mobil',
            'tujuan_peminjaman' => 'required|string|max:255',
            // 'disetujui_oleh' => 'required|exists:pegawai,nip_pegawai',
            'penanggung_jawab' => 'required|exists:pegawai,nip_pegawai',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'jenis_perjalanan' => 'required|in:Dalam Kota,Luar Kota',
            'lokasi_tujuan' => 'nullable|string|max:255',
        ]);
        
        $existingBooking = PeminjamanMobil::where('id_mobil', $request->id_mobil)
            ->where(function($query) use ($request) {
                $query->whereBetween('tanggal_pinjam', [$request->tanggal_pinjam, $request->tanggal_kembali])
                    ->orWhereBetween('tanggal_kembali', [$request->tanggal_pinjam, $request->tanggal_kembali])
                    ->orWhere(function($query) use ($request) {
                        $query->where('tanggal_pinjam', '<=', $request->tanggal_pinjam)
                            ->where('tanggal_kembali', '>=', $request->tanggal_kembali);
                    });
            })
            ->whereIn('status_persetujuan', ['Disetujui', 'Menunggu'])
            ->exists();

        if ($existingBooking) {
            return back()->withErrors(['error' => 'Mobil ini sudah dipinjam pada tanggal tersebut.'])->withInput();
        }

        // Menyimpan data peminjaman mobil
        PeminjamanMobil::create([
            'nip_pegawai' => Auth::user()->nip_pegawai, // Mengambil nip_pegawai yang login
            'id_mobil' => $request->id_mobil,
            'tujuan_peminjaman' => $request->tujuan_peminjaman,
            // 'disetujui_oleh' => $request->disetujui_oleh,
            'penanggung_jawab' => $request->penanggung_jawab,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status_peminjaman' => 'Dipinjam',
            'status_persetujuan' => 'Menunggu',
            'jenis_perjalanan' => $request->jenis_perjalanan,
            'lokasi_tujuan' => $request->lokasi_tujuan,
        ]);

        return redirect()->route('riwayat_peminjaman_mobil')->with('success', 'Peminjaman mobil berhasil dilakukan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $peminjaman = PeminjamanMobil::with(['pegawai', 'mobil', 'disetujuiOleh', 'penanggungJawab'])->findOrFail($id);
        return view('admin.mobil.detail_pengajuan', compact('peminjaman'));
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
