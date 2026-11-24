<?php

namespace App\Http\Controllers;

use App\Models\ImportantDay;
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
