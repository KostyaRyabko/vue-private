<?php

namespace App\Mail\MailSender;

use \Mail;
use Illuminate\Mail\Mailable;

class MailSender
{
    /**
     * @param Mailable $view
     * @param array $data
     * @param null $callback
     */
    public static function send(Mailable $view, $data = [], $callback = null)
    {
        Mail::send($view, $data, $callback);
    }
}