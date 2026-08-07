<?php

namespace App\Filament\Resources\MerchantGuidelineResource\Pages;

use App\Filament\Resources\MerchantGuidelineResource;
use App\Models\MerchantGuideline;
use App\Models\MerchantGuidelineVersion;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMerchantGuidelines extends ListRecords
{
    protected static string $resource = MerchantGuidelineResource::class;

    public function getSubheading(): ?string
    {
        $latest = MerchantGuidelineVersion::latestVersion();
        if ($latest) {
            $status = $latest->require_reacceptance ? ' [Requires Re-acceptance]' : ' [No Re-acceptance Required]';
            return "Current Live Version: v{$latest->version} (Published: " . $latest->created_at->format('M d, Y h:i A') . ")$status";
        }
        return "No guideline versions published yet. Click 'Publish New Version' to create the initial version snapshot.";
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('publish_version')
                ->label('Publish New Version')
                ->icon('heroicon-o-arrow-up-on-square')
                ->color('indigo')
                ->modalHeading('Publish Guidelines Version Snapshot')
                ->modalDescription('This will create a static snapshot of all active guidelines. Users must accept the latest version to register or continue.')
                ->form([
                    Textarea::make('changelog')
                        ->label('Version Changelog / Summary of Changes')
                        ->placeholder('Explain what changed in this version (e.g. updated refund policy, added delivery times)...')
                        ->rows(3)
                        ->required(),
                    Toggle::make('require_reacceptance')
                        ->label('Force Re-acceptance')
                        ->helperText('Require previously registered/approved merchants to re-accept this new version before accessing their dashboard.')
                        ->default(false),
                ])
                ->action(function (array $data) {
                    $activeGuidelines = MerchantGuideline::active()->ordered()->get([
                        'title', 'content', 'icon', 'sort_order'
                    ])->toArray();

                    if (empty($activeGuidelines)) {
                        Notification::make()
                            ->title('Cannot Publish Version')
                            ->body('You must have at least one active guideline section before publishing a version.')
                            ->danger()
                            ->send();
                        return;
                    }

                    $latest = MerchantGuidelineVersion::latestVersion();
                    $newVersion = $latest ? ($latest->version + 1) : 1;

                    MerchantGuidelineVersion::create([
                        'version' => $newVersion,
                        'changelog' => $data['changelog'],
                        'guidelines_snapshot' => $activeGuidelines,
                        'require_reacceptance' => $data['require_reacceptance'],
                    ]);

                    Notification::make()
                        ->title('Version Published Successfully')
                        ->body("Guidelines version v{$newVersion} is now live!")
                        ->success()
                        ->send();

                    // Refresh page
                    $this->redirect(static::getResource()::getUrl('index'));
                }),
        ];
    }
}
