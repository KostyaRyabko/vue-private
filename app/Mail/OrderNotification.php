<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use App\Mail\Mailer\Mailer;

class OrderNotification extends Mailer
{
    use Queueable, SerializesModels;

    public $orderId;
    public $contactName;
    private $email;
    private $pdf;
    private $type;

    /**
     * OrderNotification constructor.
     * @param int $orderId
     * @param string $email
     * @param $contactName
     * @param $pdf
     */
    public function __construct($orderId, string $email, $contactName, $pdf)
    {
        $this->orderId = $orderId;
        $this->email = $email;
        $this->contactName = $contactName;
        $this->pdf = $pdf;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to($this->email)
            ->subject("COT - Orderkännande #{$this->orderId}")
            ->view('emails.order-notification')
            ->attachData($this->pdf->output(), "Orderkännande_{$this->orderId}.pdf");
    }
}
