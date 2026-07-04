<?php

namespace App\Http\Controllers;

use App\Mail\ActiveUserMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendMail()
    {
        $user = User::where('status', '1')->first();

        if (!$user) {
            return "No active user found.";
        }

        Mail::to($user->email)->send(new ActiveUserMail($user));

        return "Email sent successfully.";
    }
}