<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class OrderPaidMail extends Mailable implements ShouldQueue
{
    public function __construct(public Order $order, public bool $forSeller = false)
    {
        $this->locale($forSeller ? 'id' : ($order->locale ?: 'id'));
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->forSeller
                ? __('Pesanan baru :order sudah dibayar', ['order' => $this->order->order_number])
                : __('Pembayaran berhasil - :order', ['order' => $this->order->order_number]),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.order-paid');
    }
}
