<?php

namespace App\Mail;

use App\Http\Requests\ContactUsRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use App\Mail\Mailer\Mailer;

class ContactUsEmail extends Mailer
{
    use Queueable, SerializesModels;

    public $data;
    /**
     * ContactUsEmail constructor.
     * @param ContactUsRequest $request
     */
    public function __construct(ContactUsRequest $request)
    {
        $this->data = (object) [
            'name' => $request->post('name'),
            'email' => $request->post('email'),
            'phone' => $request->post('phone'),
            'company_name' => $request->post('company_name'),
            'message' => $request->post('message'),
        ];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to(config('property.contact_email'))->view('emails.contact-us');
    }
}
