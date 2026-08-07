<?php

namespace App\Filament\Resources\JobPostResource\Pages;

use App\Filament\Resources\JobPostResource;
use App\Models\JobPost;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListJobPosts extends ListRecords
{
    protected static string $resource = JobPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    /**
     * Show an in-page notification when there are pending job posts.
     */
    public function mount(): void
    {
        parent::mount();

        $pending = JobPost::where('status', 'pending_review')->count();

        if ($pending > 0) {
            Notification::make()
                ->title($pending . ' New Job Post(s) Pending Review')
                ->body('Please review the pending job posts. Use the "Pending Review" filter to find them.')
                ->warning()
                ->persistent()
                ->send();
        }
    }

    /**
     * Override default table to filter pending_review first.
     */
    protected function getDefaultTableSortColumn(): ?string
    {
        return 'created_at';
    }

    protected function getDefaultTableSortDirection(): ?string
    {
        return 'desc';
    }
}
