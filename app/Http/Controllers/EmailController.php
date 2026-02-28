<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function showForm()
    {
        return view('email-form');
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'recipients' => 'required|string',
            'subject' => 'required|string',
        ]);
        
        // Convertir la chaîne de destinataires en tableau
        $recipients = explode(',', $request->recipients);
        $recipients = array_map('trim', $recipients);
        
        $subject = $request->subject;
        
        // Envoyer l'e-mail à chaque destinataire
        foreach ($recipients as $recipient) {
            Mail::send('email-template', [], function ($message) use ($recipient, $subject) {
                $message->to($recipient)
                        ->subject($subject);
            });
        }
        
        return redirect()->back()->with('success', 'E-mail envoyé avec succès à ' . implode(', ', $recipients));
    }
}