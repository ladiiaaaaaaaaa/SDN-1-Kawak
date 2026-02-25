<?php

namespace App\Http\Controllers;

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function form()
    {
        return view('contact.form');
    }

    public function submit()
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Kirim email
        Mail::send('emails.contact', $validated, function (Message $message) use ($validated) {
            $message->to('sekolah@example.com')
                ->subject('Pesan Baru: ' . $validated['subject'])
                ->replyTo($validated['email']);
        });

        return redirect()->back()
            ->with('success', 'Pesan Anda telah dikirim. Terima kasih telah menghubungi kami!');
    }
}
