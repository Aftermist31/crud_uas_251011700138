<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest('id')->get();
        return view('page.event', compact('events'));
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('page.detail-event', compact('event'));
    }
}
