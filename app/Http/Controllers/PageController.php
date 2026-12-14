<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use App\Support\Notify;
use Illuminate\Support\Facades\Mail;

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

                $message = ContactMessage::create($data);

        // দোকানের মালিককে জানানো, "Reply" চাপলে সরাসরি কাস্টমারের কাছে যাবে
        if (config('shop.email')) {
            Notify::send(function () use ($message) {
                $text = 'New message from ' . $message->name . ' <' . $message->email . ">\n"
                    . 'Subject: ' . $message->subject . "\n\n"
                    . $message->message . "\n\n"
                    . 'Open it: ' . url('/admin/messages/' . $message->id);

                Mail::raw($text, function ($mail) use ($message) {
                    $mail->to(config('shop.email'))
                        ->replyTo($message->email)
                        ->subject('New message: ' . $message->subject);
                });
            });
        }

        return redirect('/contact')->with('success', 'Thank you! Your message has been sent. We will reply soon.');
    }
}
