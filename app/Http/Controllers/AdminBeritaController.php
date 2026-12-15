<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;

class AdminBeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest('id')->get();
        return view('admin.beritas.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.beritas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'isi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg|max:2048',
        ]);

        $imagePath = uniqid('berita_') . '.jpg';
        $request->file('gambar')->move(public_path('upload'), $imagePath);

        Berita::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tanggal' => $request->tanggal,
            'isi' => $request->isi,
            'gambar' => $imagePath,
        ]);

        return redirect()->route('beritas.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.beritas.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg|max:2048',
        ]);

        $berita = Berita::findOrFail($id);
        $imagePath = $berita->gambar;

        if ($request->hasFile('gambar')) {
            $imagePath = uniqid('berita_') . '.jpg';
            $request->file('gambar')->move(public_path('upload'), $imagePath);
        }

        $berita->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tanggal' => $request->tanggal,
            'isi' => $request->isi,
            'gambar' => $imagePath,
        ]);

        return redirect()->route('beritas.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();
        return redirect()->route('beritas.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
