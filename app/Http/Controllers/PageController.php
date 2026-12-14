<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        // বট ধরার ফাঁদ: "website" ঘরটা মানুষ দেখতে পায় না, তাই কিছু লেখা থাকলে সেটা বট
        if ($request->filled('website')) {
            return redirect('/contact')->with('success', 'Thank you! Your message has been sent.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:3000',
        ]);

        ContactMessage::create($data);

        return redirect('/contact')->with('success', 'Thank you! Your message has been sent. We will reply soon.');
    }
}
