<?php

namespace App\Services;

use App\Mail\EmailToSupport;
use App\Mail\MailSender\MailSender;

class SupportService
{
    public function emailToSupport($message)
    {
        $user = session('user');
        MailSender::send(new EmailToSupport($user, $message));
    }
}
