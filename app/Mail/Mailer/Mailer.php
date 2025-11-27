<?php

namespace App\Mail\Mailer;

use Illuminate\Mail\Mailable;

class Mailer extends Mailable
{
    /**
     * Set the recipients of the message.
     *
     * @param  object|array|string  $address
     * @param  string|null  $name
     * @return $this
     */
    public function to($address, $name = null)
    {
        if (config('app.env') !== 'prod') {
            $address = 'cot-emails@develit.se';
        }

        return $this->setAddress($address, $name, 'to');
    }
}