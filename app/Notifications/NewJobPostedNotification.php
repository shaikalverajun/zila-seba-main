<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\JobPost;

class NewJobPostedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $job;

    /**
     * Create a new notification instance.
     */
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
        return ['database']; // Removed mail for admin to prevent spam, or we can add it later
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_job_posted',
            'title' => 'New Job Pending Review',
            'message' => 'A new job "' . $this->job->title . '" by ' . $this->job->company_name . ' has been posted and is waiting for approval.',
            'url' => url('/admin/job-posts/' . $this->job->id),
            'icon' => 'fas fa-briefcase',
        ];
    }
}
