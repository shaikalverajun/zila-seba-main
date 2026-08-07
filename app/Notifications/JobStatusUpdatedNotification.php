<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\JobPost;

class JobStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $job;

    public function __construct(JobPost $job)
    {
        $this->job = $job;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $statusText = strtoupper($this->job->status);
        $message = "Your job post '{$this->job->title}' status has been updated to: {$statusText}.";
        
        if ($this->job->status === 'approved') {
            $message = "Great news! Your job post '{$this->job->title}' has been approved and is now live on our platform.";
        } elseif ($this->job->status === 'rejected') {
            $message = "Unfortunately, your job post '{$this->job->title}' was rejected. Please review our guidelines and update your post.";
        }

        return (new MailMessage)
                    ->subject("Job Post Status Update: {$statusText}")
                    ->greeting("Hello {$notifiable->name},")
                    ->line($message)
                    ->action('View My Listings', url('/jobs/my-listings'))
                    ->line('Thank you for using Zila Seba!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'job_status_updated',
            'title' => 'Job Status: ' . ucfirst($this->job->status),
            'message' => 'Your job "' . $this->job->title . '" is now ' . $this->job->status . '.',
            'url' => url('/jobs/my-listings'),
            'icon' => 'fas fa-info-circle',
        ];
    }
}
