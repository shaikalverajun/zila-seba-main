<?php
/**
 * Email view: resources/views/emails/job-application-received.blade.php
 * Uses Markdown email rendering.
 */

@component('mail::message')
# New Application for {{ $job->title }}

You have received a new application for your job posting.

**Applicant Details**
- Name: {{ $applicant->name ?? 'N/A' }}
- Email: {{ $applicant->email }}
- Phone: {{ $applicant->phone }}

@component('mail::table')
| Field | Value |
|-------|-------|
| **CV** | [Download]({{ asset(Storage::url($application->cv_path)) }}) |
| **Portfolio** | @if($application->portfolio_link)<a href="{{ $application->portfolio_link }}" target="_blank">Link</a>@else N/A @endif |
| **Status** | {{ ucfirst($application->status) }} |
@endcomponent

@component('mail::button', ['url' => route('filament.resources.job-application-resource.view', $application)])
View Application in Admin Panel
@endcomponent

Thanks,<br/>{{ config('app.name') }}
@endcomponent
