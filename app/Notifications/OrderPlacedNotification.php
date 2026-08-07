<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification
{
    use Queueable;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return $notifiable->email ? ['database', 'mail'] : ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = 'Order Placed - Zila Hat';
        $greeting = 'Hello ' . $notifiable->name . ',';
        $lines = [];
        $actionUrl = url('/dashboard');

        if ($notifiable->user_type === 'admin') {
            $subject = '[Admin] New Order Placed - Zila Hat';
            $lines[] = 'A new order has been placed on Zila Hat.';
            $lines[] = 'Order ID: #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
            $lines[] = 'Total Amount: ৳' . number_format($this->order->total_amount, 2);
            $actionUrl = url('/admin');
        } elseif ($notifiable->user_type === 'merchant') {
            $subject = 'New Store Order Received - Zila Hat';
            $lines[] = 'You have received a new order for your products on Zila Hat.';
            $lines[] = 'Order ID: #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
            $actionUrl = url('/merchant/orders');
        } else {
            $subject = 'Your Order Placed Successfully - Zila Hat';
            $lines[] = 'Thank you for your order! Your order has been placed successfully and is now pending review.';
            $lines[] = 'Order ID: #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
            $lines[] = 'Total Amount: ৳' . number_format($this->order->total_amount, 2);
            $actionUrl = url('/dashboard');
        }

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting($greeting);

        foreach ($lines as $line) {
            $mail->line($line);
        }

        return $mail
            ->action('View Order details', $actionUrl)
            ->line('Thank you for using Zila Seba!');
    }

    public function toArray(object $notifiable): array
    {
        $title = 'Order Placed';
        $message = 'Order #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT) . ' has been placed.';

        if ($notifiable->user_type === 'admin') {
            $title = 'New Order on Platform';
            $message = 'A new order #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT) . ' was placed for ৳' . number_format($this->order->total_amount, 2);
        } elseif ($notifiable->user_type === 'merchant') {
            $title = 'New Store Order';
            $message = 'You received a new order #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
        }

        return [
            'order_id' => $this->order->id,
            'title' => $title,
            'message' => $message,
            'amount' => $this->order->total_amount,
            'type' => 'order_placed',
        ];
    }
}
