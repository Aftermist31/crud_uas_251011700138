<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lapangan;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminLapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->get();

        return view('admin.lapangans.index', compact('lapangans'));
    }

    public function create()
    {
        return view('admin.lapangans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|in:Baik,Perlu Perawatan,Dalam Perbaikan',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('gambar')) {
            $imagePath = uniqid() . '.jpg';
            $request->file('gambar')->move(
                public_path('upload'), $imagePath
            );
        }

        Lapangan::create([
            'nama_lapangan' => $request->nama_lapangan,
            'jenis' => $request->jenis,
            'lokasi' => $request->lokasi,
            'kondisi' => $request->kondisi,
            'deskripsi' => $request->deskripsi,
            'gambar' => $imagePath,
        ]);

        return redirect()->route('lapangans.index')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        return view('admin.lapangans.edit', compact('lapangan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|in:Baik,Perlu Perawatan,Dalam Perbaikan',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg|max:2048',
        ]);

        $lapangan = Lapangan::findOrFail($id);

        $imagePath = $lapangan->gambar;

        if ($request->hasFile('gambar')) {
            $imagePath = uniqid() . '.jpg';

            $request->file('gambar')->move(
                public_path('upload'), $imagePath
            );
        }

        $lapangan->update([
            'nama_lapangan' => $request->nama_lapangan,
            'jenis' => $request->jenis,
            'lokasi' => $request->lokasi,
            'kondisi' => $request->kondisi,
            'deskripsi' => $request->deskripsi,
            'gambar' => $imagePath,
        ]);

        return redirect()->route('lapangans.index')
            ->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $lapangan->delete();

        return redirect()->route('lapangans.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }

    public function cetakPdf()
    {
        $lapangans = Lapangan::all();

        $pdf = Pdf::loadView(
            'admin.lapangans.pdf',
            compact('lapangans')
        )->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-lapangan.pdf');
    }
}