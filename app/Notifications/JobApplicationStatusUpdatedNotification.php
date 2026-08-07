<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\JobApplication;

class JobApplicationStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $application;

    public function __construct(JobApplication $application)
    {
        $this->application = $application;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'job_application_status_updated',
            'title' => 'Application Status Updated',
            'message' => 'Your application for ' . $this->application->jobPost->title . ' has been ' . ucfirst($this->application->status),
            'job_post_id' => $this->application->job_post_id,
            'application_id' => $this->application->id,
            'url' => route('dashboard.my-applications'),
        ];
    }
}
