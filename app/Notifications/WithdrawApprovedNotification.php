<?php

namespace App\Notifications;

use App\Models\WithdrawRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WithdrawApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(public WithdrawRequest $withdrawRequest) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'           => 'withdraw_approved',
            'withdraw_id'    => $this->withdrawRequest->id,
            'amount'         => $this->withdrawRequest->amount,
            'payment_method' => $this->withdrawRequest->payment_method,
            'transaction_id' => $this->withdrawRequest->transaction_id,
            'message'        => 'Your withdraw request of ৳' . number_format($this->withdrawRequest->amount, 0) . ' has been approved and payment has been sent.',
        ];
    }
}
