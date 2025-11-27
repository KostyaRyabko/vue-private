<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactUsRequest;
use App\Mail\ContactUsEmail;
use App\Mail\MailSender\MailSender;

class ContactUsController extends Controller
{
    public function index()
    {
        return view('contact-us.contact-us');
    }

    public function sendEmail(ContactUsRequest $request)
    {
        MailSender::send(new ContactUsEmail($request));

        return back()->with('success', 'message.success.contact_us_email');
    }
}
