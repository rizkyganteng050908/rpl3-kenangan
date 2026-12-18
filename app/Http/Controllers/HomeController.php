<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use App\Models\GuestMessage;

class HomeController extends Controller
{
    public function index()
    {
        $photos = Photo::latest()->get();
        $messages = GuestMessage::latest()->get();
        return view('home', compact('photos', 'messages'));
    }

    public function storeMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:40',
            'message' => 'required|string|max:300',
        ]);

        GuestMessage::create($request->only('name', 'message'));
        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}