<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lapangan;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Event;

class LapanganController extends Controller
{
    public function home()
    {
        $lapangans = Lapangan::all();
        $beritas = Berita::latest('id')->get();
        $galeris = Galeri::latest('id')->get();
        $events = Event::latest('id')->get();

        return view('page.home', compact(
            'lapangans',
            'beritas',
            'galeris',
            'events'
        ));
    }

    public function index()
    {
        $lapangans = Lapangan::all();

        return view('page.lapangan', compact('lapangans'));
    }

    public function show($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        return view('page.detail', compact('lapangan'));
    }
}