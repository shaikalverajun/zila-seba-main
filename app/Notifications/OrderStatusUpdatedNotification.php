<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification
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
        $statusStr = ucfirst($this->order->status);
        $subject = "Order Status Updated: {$statusStr} - Zila Hat";
        $greeting = 'Hello ' . $notifiable->name . ',';
        $lines = [];
        $actionUrl = url('/dashboard');

        if ($notifiable->user_type === 'admin') {
            $subject = "[Admin] Order #ORD-" . str_pad($this->order->id, 5, '0', STR_PAD_LEFT) . " status updated to {$statusStr}";
            $lines[] = 'An order status has been updated on the platform.';
            $lines[] = 'Order ID: #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
            $lines[] = "New Status: {$statusStr}";
            $actionUrl = url('/admin');
        } elseif ($notifiable->user_type === 'merchant') {
            $subject = "Store Order Status Updated: {$statusStr} - Zila Hat";
            $lines[] = 'Your store order status has been successfully updated.';
            $lines[] = 'Order ID: #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
            $lines[] = "New Status: {$statusStr}";
            $actionUrl = url('/merchant/orders');
        } else {
            $subject = "Your Order is {$statusStr} - Zila Hat";
            $lines[] = "The status of your order has been updated to: {$statusStr}.";
            $lines[] = 'Order ID: #ORD-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
            
            if ($this->order->status === 'confirmed') {
                $lines[] = 'The merchant has confirmed your order. It is now being processed.';
            } elseif ($this->order->status === 'shipped') {
                $lines[] = 'Your order has been shipped and is on its way to your delivery address.';
            } elseif ($this->order->status === 'delivered') {
                $lines[] = 'Your order has been successfully delivered. Thank you for shopping with Zila Hat!';
            } elseif ($this->order->status === 'cancelled') {
                $lines[] = 'We regret to inform you that your order has been cancelled.';
            }
            
            $actionUrl = url('/dashboard/orders');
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
        $statusStr = ucfirst($this->order->status);
        $title = "Order Status Updated";
        $message = "Order #ORD-" . str_pad($this->order->id, 5, '0', STR_PAD_LEFT) . " status is now: {$statusStr}.";

        if ($notifiable->user_type === 'admin') {
            $title = "Platform Order Status Updated";
            $message = "Order #ORD-" . str_pad($this->order->id, 5, '0', STR_PAD_LEFT) . " updated to {$statusStr}.";
        } elseif ($notifiable->user_type === 'merchant') {
            $title = "Store Order Status Updated";
            $message = "Store order #ORD-" . str_pad($this->order->id, 5, '0', STR_PAD_LEFT) . " updated to {$statusStr}.";
        }

        return [
            'order_id' => $this->order->id,
            'title' => $title,
            'message' => $message,
            'status' => $this->order->status,
            'type' => 'order_status_updated',
        ];
    }
}
