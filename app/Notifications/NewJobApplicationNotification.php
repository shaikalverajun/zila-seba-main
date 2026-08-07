<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\JobApplication;

class NewJobApplicationNotification extends Notification implements ShouldQueue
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
            'type' => 'new_job_application',
            'title' => 'New Application Received',
            'message' => 'You have received a new application for ' . $this->application->jobPost->title,
            'job_post_id' => $this->application->job_post_id,
            'application_id' => $this->application->id,
            'url' => route('dashboard.job-requests', ['job_post_id' => $this->application->job_post_id]),
        ];
    }
}
