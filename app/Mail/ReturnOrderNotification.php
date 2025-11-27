<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use App\Mail\Mailer\Mailer;

class ReturnOrderNotification extends Mailer
{
    use Queueable, SerializesModels;

    public $orderId;
    public $objectNumber;
    public $contactName;
    private $email;
    private $pdf;

    /**
     * ReturnOrderNotification constructor.
     * @param int $orderId
     * @param string $email
     * @param $contactName
     * @param $pdf
     */
    public function __construct(int $orderId, string $email, $contactName, $pdf, $objectNumber)
    {
        $this->orderId = $orderId;
        $this->email = $email;
        $this->contactName = $contactName;
        $this->pdf = $pdf;
        $this->objectNumber = $objectNumber;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to($this->email)
            ->subject("COT - Retursedel #{$this->orderId}")
            ->view('emails.return-order-notification', ['objectNumber' => $this->objectNumber])
            ->attachData($this->pdf->output(), "Retursedel_{$this->orderId}.pdf");
    }
}
