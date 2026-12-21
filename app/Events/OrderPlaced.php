<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * SaaS: one channel per shop. A shared "orders" channel would push every
     * shop's new orders to every merchant's admin panel.
     */
    public function broadcastOn(): Channel
    {
        return new PrivateChannel('tenant.' . $this->order->tenant_id . '.orders');
    }

    public function broadcastAs(): string
    {
        return 'order.placed';
    }

    public function broadcastWith(): array
    {
        return [
            'id'            => $this->order->id,
            'order_number'  => $this->order->order_number,
            'customer_name' => $this->order->customer_name,
            'total_amount'  => $this->order->total_amount,
            'created_at'    => $this->order->created_at?->toDateTimeString(),
        ];
    }
}
