<?php

namespace App\Mail;

use App\Model\Order; // Ensure the namespace is correct
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderCanceled extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject('Ihre Bestellung wurde storniert')
                    ->markdown('emails.orders.canceled');
    }

}
