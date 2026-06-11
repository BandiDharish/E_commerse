<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderSucessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $type;

    /**
     * Create a new message instance.
     */
    public function __construct(
        Order $order,
        $type = 'user'
    ) {
        $this->order = $order;
        $this->type = $type;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(

            subject:
            $this->type == 'admin'
            ? 'New Order Received #' .
                $this->order->id
            : 'Order Placed Successfully #' .
                $this->order->id

        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(

            view:
            'emails.order-success',

            with: [

                'order' =>
                $this->order,

                'type' =>
                $this->type,
            ],
        );
    }

    /**
     * Get attachments.
     */
    public function attachments(): array
    {
        return [];
    }
}