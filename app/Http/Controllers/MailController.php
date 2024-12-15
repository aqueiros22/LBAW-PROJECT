<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailModel;

class MailController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $mailData = [
            'email' => $request->email,
        ];

        Mail::to($request->email)->send(new MailModel($mailData));

        return redirect()->route('home')->with('success', 'Password recovery email sent.');
    }
}