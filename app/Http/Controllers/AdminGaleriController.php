<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;

class AdminGaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest('id')->get();
        return view('admin.galeris.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg|max:2048',
        ]);

        $imagePath = uniqid('galeri_') . '.jpg';
        $request->file('gambar')->move(public_path('upload'), $imagePath);

        Galeri::create([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'gambar' => $imagePath,
        ]);

        return redirect()->route('galeris.index')
            ->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('admin.galeris.edit', compact('galeri'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg|max:2048',
        ]);

        $galeri = Galeri::findOrFail($id);
        $imagePath = $galeri->gambar;

        if ($request->hasFile('gambar')) {
            $imagePath = uniqid('galeri_') . '.jpg';
            $request->file('gambar')->move(public_path('upload'), $imagePath);
        }

        $galeri->update([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'gambar' => $imagePath,
        ]);

        return redirect()->route('galeris.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        $galeri->delete();
        return redirect()->route('galeris.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }
}
