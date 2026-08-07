<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\User;
use App\Models\Order;
use App\Models\Merchant;
use App\Models\WithdrawRequest;
use App\Models\Event;
use App\Models\JobPost;
use Illuminate\Support\Collection;

class RecentActivitiesTimelineWidget extends Widget
{
    protected string $view = 'filament.widgets.recent-activities-timeline';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $activities = collect();

        // Fetch new users
        $users = User::latest()->take(5)->get()->map(function ($user) {
            return [
                'type' => 'user',
                'title' => 'New User Registration',
                'description' => $user->name . ' just joined the platform.',
                'time' => $user->created_at,
                'icon' => 'heroicon-o-user-plus',
                'color' => 'text-blue-500',
                'bg' => 'bg-blue-50',
                'border' => 'border-blue-200',
            ];
        });

        // Fetch new orders
        $orders = Order::latest()->take(5)->get()->map(function ($order) {
            return [
                'type' => 'order',
                'title' => 'New Order Placed',
                'description' => 'Order #' . str_pad($order->id, 4, '0', STR_PAD_LEFT) . ' placed for BDT ' . $order->total_amount,
                'time' => $order->created_at,
                'icon' => 'heroicon-o-shopping-cart',
                'color' => 'text-emerald-500',
                'bg' => 'bg-emerald-50',
                'border' => 'border-emerald-200',
            ];
        });

        // Fetch merchant requests
        $merchants = Merchant::latest()->take(5)->get()->map(function ($merchant) {
            $isPending = $merchant->verification_status === 'pending';
            return [
                'type' => 'merchant',
                'title' => $isPending ? 'New Merchant Request' : 'Merchant Approved',
                'description' => $merchant->shop_name . ' (' . $merchant->verification_status . ')',
                'time' => $merchant->created_at,
                'icon' => 'heroicon-o-building-storefront',
                'color' => $isPending ? 'text-amber-500' : 'text-emerald-500',
                'bg' => $isPending ? 'bg-amber-50' : 'bg-emerald-50',
                'border' => $isPending ? 'border-amber-200' : 'border-emerald-200',
            ];
        });

        // Fetch withdraw requests
        $withdraws = WithdrawRequest::latest()->take(5)->get()->map(function ($withdraw) {
            $isPending = $withdraw->status === 'pending';
            return [
                'type' => 'withdraw',
                'title' => $isPending ? 'New Withdraw Request' : 'Withdraw Processed',
                'description' => ($withdraw->merchant?->shop_name ?? 'Merchant') . ' requested BDT ' . $withdraw->amount . ' (' . $withdraw->status . ')',
                'time' => $withdraw->created_at,
                'icon' => 'heroicon-o-banknotes',
                'color' => $isPending ? 'text-amber-500' : 'text-emerald-500',
                'bg' => $isPending ? 'bg-amber-50' : 'bg-emerald-50',
                'border' => $isPending ? 'border-amber-200' : 'border-emerald-200',
            ];
        });

        // Fetch events
        $events = Event::latest()->take(5)->get()->map(function ($event) {
            $isPending = $event->status === 'pending';
            return [
                'type' => 'event',
                'title' => $isPending ? 'New Event Submitted' : 'Event Published',
                'description' => $event->title . ' (' . $event->status . ')',
                'time' => $event->created_at,
                'icon' => 'heroicon-o-calendar',
                'color' => $isPending ? 'text-amber-500' : 'text-emerald-500',
                'bg' => $isPending ? 'bg-amber-50' : 'bg-emerald-50',
                'border' => $isPending ? 'border-amber-200' : 'border-emerald-200',
            ];
        });

        // Fetch job posts
        $jobPosts = JobPost::latest()->take(5)->get()->map(function ($jobPost) {
            $isPending = $jobPost->status === 'pending_review';
            return [
                'type' => 'job_post',
                'title' => $isPending ? 'New Job Posted' : 'Job Status Updated',
                'description' => $jobPost->title . ' at ' . $jobPost->company_name . ' (' . $jobPost->status . ')',
                'time' => $jobPost->created_at,
                'icon' => 'heroicon-o-briefcase',
                'color' => $isPending ? 'text-amber-500' : 'text-emerald-500',
                'bg' => $isPending ? 'bg-amber-50' : 'bg-emerald-50',
                'border' => $isPending ? 'border-amber-200' : 'border-emerald-200',
            ];
        });

        $activities = $activities->concat($users)
            ->concat($orders)
            ->concat($merchants)
            ->concat($withdraws)
            ->concat($events)
            ->concat($jobPosts)
            ->sortByDesc('time')
            ->take(10)
            ->values();

        $unreadCount = Order::where('status', 'pending')->count() +
            WithdrawRequest::where('status', 'pending')->count() +
            Event::where('status', 'pending')->count() +
            JobPost::where('status', 'pending_review')->count() +
            Merchant::where('verification_status', 'pending')->count();

        return [
            'activities' => $activities,
            'unreadCount' => $unreadCount,
        ];
    }
}
