<?php

namespace App\Observers;

use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Actions\Action;

class AdminNotificationObserver
{
    /**
     * Get all admin users to notify.
     */
    protected static function getAdmins()
    {
        return User::where(function ($q) {
            $q->where('user_type', 'admin')
              ->orWhereHas('roles', fn ($r) => $r->where('name', 'super_admin'));
        })->get();
    }

    /**
     * Send a Filament database notification to all admins.
     */
    protected static function notifyAdmins(string $title, string $body, string $icon, string $color, ?string $url = null): void
    {
        $admins = self::getAdmins();
        if ($admins->isEmpty()) return;

        $notification = Notification::make()
            ->title($title)
            ->body($body)
            ->icon($icon)
            ->color($color);

        if ($url) {
            $notification->actions([
                Action::make('view')
                    ->label('View')
                    ->url($url)
                    ->markAsRead(),
            ]);
        }

        $notification->sendToDatabase($admins);
    }

    // ─── Order Created ───────────────────────────────────────────────────
    public static function orderCreated(\App\Models\Order $order): void
    {
        self::notifyAdmins(
            title: 'New Order Received',
            body: 'Order #' . $order->id . ' placed' . ($order->phone ? ' by ' . $order->phone : ''),
            icon: 'heroicon-o-shopping-cart',
            color: 'success',
            url: '/admin/orders/' . $order->id,
        );
    }

    // ─── Marketplace Post Created ─────────────────────────────────────────
    public static function marketplacePostCreated(\App\Models\MarketplacePost $post): void
    {
        self::notifyAdmins(
            title: 'New Marketplace Post',
            body: 'Post: ' . \Illuminate\Support\Str::limit($post->title ?? 'Untitled', 50),
            icon: 'heroicon-o-tag',
            color: 'info',
            url: '/admin/marketplace-posts/' . $post->id,
        );
    }

    // ─── Event Created ─────────────────────────────────────────────────────
    public static function eventCreated(\App\Models\Event $event): void
    {
        self::notifyAdmins(
            title: 'New Event Added',
            body: 'Event: ' . \Illuminate\Support\Str::limit($event->title ?? 'Untitled', 50),
            icon: 'heroicon-o-calendar',
            color: 'warning',
            url: '/admin/events/' . $event->id,
        );
    }

    // ─── Service Entry Created ─────────────────────────────────────────────
    public static function serviceEntryCreated(\App\Models\ServiceEntry $entry): void
    {
        self::notifyAdmins(
            title: 'New Service Entry',
            body: 'Service: ' . \Illuminate\Support\Str::limit($entry->name ?? 'Untitled', 50),
            icon: 'heroicon-o-wrench-screwdriver',
            color: 'info',
            url: '/admin/service-entries/' . $entry->id,
        );
    }

    // ─── Job Post Created ──────────────────────────────────────────────────
    public static function jobPostCreated(\App\Models\JobPost $job): void
    {
        self::notifyAdmins(
            title: 'New Job Posted',
            body: 'Job: ' . \Illuminate\Support\Str::limit($job->title ?? 'Untitled', 50),
            icon: 'heroicon-o-briefcase',
            color: 'primary',
            url: '/admin/job-posts/' . $job->id,
        );
    }

    // ─── User Registered ───────────────────────────────────────────────────
    public static function userCreated(\App\Models\User $user): void
    {
        self::notifyAdmins(
            title: 'New User Registered',
            body: 'User: ' . $user->name . ' (' . $user->email . ')',
            icon: 'heroicon-o-user-plus',
            color: 'success',
            url: '/admin/users/' . $user->id,
        );
    }

    // ─── Merchant Created ──────────────────────────────────────────────────
    public static function merchantCreated(\App\Models\Merchant $merchant): void
    {
        self::notifyAdmins(
            title: 'New Merchant Applied',
            body: 'Merchant: ' . \Illuminate\Support\Str::limit($merchant->shop_name ?? $merchant->owner_name ?? 'Unknown', 50),
            icon: 'heroicon-o-building-storefront',
            color: 'warning',
            url: '/admin/merchants/' . $merchant->id,
        );
    }

    // ─── Helicopter Booking Created ────────────────────────────────────────
    public static function helicopterBookingCreated(\App\Models\HelicopterBooking $booking): void
    {
        self::notifyAdmins(
            title: 'New Helicopter Booking',
            body: 'Booking by ' . $booking->name . ' - ' . $booking->trip_type,
            icon: 'heroicon-o-paper-airplane',
            color: 'danger',
            url: '/admin/helicopter-bookings/' . $booking->id,
        );
    }
}
