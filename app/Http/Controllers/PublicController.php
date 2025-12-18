<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public function home() {
        return view('welcome');
    }
    public function contact_us() {
        return view('contactus.contact-us');
    }

    public function send_email(Request $request) {
        $user_name = $request->input("username");
        $user_email = $request->input("email");
        $user_message = $request->input("body");

        Mail::to($user_email)->send(new ContactMail($user_name, $user_email, $user_message));

        return redirect(route('home'))->with('message', 'Email inviata con successo!');
    }

}
