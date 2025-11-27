<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use App\Mail\Mailer\Mailer;

class EmailToSupport extends Mailer
{
    use Queueable, SerializesModels;

    public $user;
    /**
     * @var string
     */
    public $userMessage;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, string $userMessage)
    {
        //
        $this->user = $user;
        $this->userMessage = $userMessage;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to(config('property.support_email'))->view('emails.email-to-support');
    }
}
