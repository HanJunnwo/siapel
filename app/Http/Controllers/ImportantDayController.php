<?php

namespace App\Http\Controllers;

use App\Models\ImportantDay;
use App\Models\User;
use Illuminate\Http\Request;

class ImportantDayController extends Controller
{
    /**
     * Tampilkan daftar seluruh hari penting.
     */
    public function index(Request $request)
    {
        $query = ImportantDay::withCount('attendances')->orderBy('tanggal', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_acara', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('target_user')) {
            $query->where('target_user', $request->target_user);
        }

        $events = $query->paginate(15)->withQueryString();

        return view('admin.hari-penting.index', compact('events'));
    }

    /**
     * Tampilkan form tambah hari penting.
     */
    public function create()
    {
        return view('admin.hari-penting.create');
    }

    /**
     * Simpan jadwal hari penting baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_acara'   => 'required|string|max:255',
            'tanggal'      => 'required|date',
            'jam_mulai'    => 'required|date_format:H:i',
            'jam_selesai'  => 'required|date_format:H:i|after:jam_mulai',
            'target_user'  => 'required|in:semua,pegawai_saja',
            'keterangan'   => 'nullable|string',
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        ImportantDay::create($request->all());

        return redirect()->route('admin.hari-penting.index')->with('success', 'Jadwal Hari Penting berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail peserta & status absensi (sudah absen & belum absen) untuk hari penting tertentu.
     */
    public function show(Request $request, $id)
    {
        $hariPenting = ImportantDay::findOrFail($id);

        // Subquery closure presensi spesifik acara hari penting ini
        $attSubquery = function ($q) use ($hariPenting) {
            $q->where('important_day_id', $hariPenting->id)
              ->orWhere(function ($sub) use ($hariPenting) {
                  $sub->where('jenis', 'hari_penting')
                      ->whereDate('tanggal', $hariPenting->tanggal);
              });
        };

        // Query dasar peserta wajib hadir (non-admin)
        $baseTargetQuery = User::where('role', '!=', 'admin');
        if ($hariPenting->target_user === 'pegawai_saja') {
            $baseTargetQuery->where('tipe_user', 'pegawai');
        } else {
            $baseTargetQuery->whereIn('tipe_user', ['pegawai', 'pemagang']);
        }

        // Kalkulasi Statistik Keseluruhan
        $totalTarget   = (clone $baseTargetQuery)->count();
        $totalHadir    = (clone $baseTargetQuery)->whereHas('attendances', $attSubquery)->count();
        $totalBelum    = max(0, $totalTarget - $totalHadir);
        $rate          = $totalTarget > 0 ? round(($totalHadir / $totalTarget) * 100, 1) : 0;
        $countPegawai  = (clone $baseTargetQuery)->where('tipe_user', 'pegawai')->count();
        $countPemagang = (clone $baseTargetQuery)->where('tipe_user', 'pemagang')->count();

        // Query peserta dengan relasi attendance
        $usersQuery = (clone $baseTargetQuery)->with(['attendances' => $attSubquery]);

        // Filter: Tipe User (Pegawai ASN vs Pemagang)
        if ($request->filled('tipe_user') && in_array($request->tipe_user, ['pegawai', 'pemagang'])) {
            $usersQuery->where('tipe_user', $request->tipe_user);
        }

        // Filter: Status Absensi (sudah absen vs belum absen)
        if ($request->status === 'hadir') {
            $usersQuery->whereHas('attendances', $attSubquery);
        } elseif ($request->status === 'belum') {
            $usersQuery->whereDoesntHave('attendances', $attSubquery);
        }

        // Filter: Pencarian Nama / NIP / NIM / Bidang / Instansi
        if ($request->filled('search')) {
            $search = trim($request->search);
            $usersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('nim_nisn', 'like', "%{$search}%")
                  ->orWhere('bidang', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%");
            });
        }

        $users = $usersQuery->orderBy('name', 'asc')->paginate(25)->withQueryString();

        $stats = [
            'totalTarget'   => $totalTarget,
            'totalHadir'    => $totalHadir,
            'totalBelum'    => $totalBelum,
            'rate'          => $rate,
            'countPegawai'  => $countPegawai,
            'countPemagang' => $countPemagang,
        ];

        return view('admin.hari-penting.show', compact('hariPenting', 'users', 'stats'));
    }

    /**
     * Tampilkan form edit hari penting.
     */
    public function edit($id)
    {
        $hariPenting = ImportantDay::findOrFail($id);
        return view('admin.hari-penting.edit', compact('hariPenting'));
    }

    /**
     * Perbarui jadwal hari penting.
     */
    public function update(Request $request, $id)
    {
        $hariPenting = ImportantDay::findOrFail($id);

        $request->validate([
            'nama_acara'   => 'required|string|max:255',
            'tanggal'      => 'required|date',
            'jam_mulai'    => 'required|date_format:H:i',
            'jam_selesai'  => 'required|date_format:H:i|after:jam_mulai',
            'target_user'  => 'required|in:semua,pegawai_saja',
            'keterangan'   => 'nullable|string',
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $hariPenting->update($request->all());

        return redirect()->route('admin.hari-penting.index')->with('success', 'Jadwal Hari Penting berhasil diperbarui.');
    }

    /**
     * Hapus jadwal hari penting.
     */
    public function destroy($id)
    {
        $hariPenting = ImportantDay::findOrFail($id);
        $hariPenting->delete();

        return redirect()->route('admin.hari-penting.index')->with('success', 'Jadwal Hari Penting berhasil dihapus.');
    }
}
