<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        try {
            Mail::raw(
                "Nama: {$validated['name']}\n" .
                "Email: {$validated['email']}\n\n" .
                "Pesan:\n{$validated['message']}",
                function ($mail) use ($validated) {
                    $mail->to('alipsaefll@gmail.com')
                        ->subject("Portfolio Contact: {$validated['subject']}")
                        ->replyTo($validated['email'], $validated['name']);
                }
            );
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send message. Please try again later.',
                ], 500);
            }

            return back()->withInput()->with('error', 'Failed to send message. Please try again later.');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully! Thank you, I will reply shortly.',
            ]);
        }

        return back()->with('success', 'Message sent successfully! Thank you, I will reply shortly.');
    }
}
