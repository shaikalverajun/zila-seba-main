<?php

namespace App\Filament\Resources;

use App\Models\JobApplication;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use Illuminate\Database\Eloquent\Builder;

class JobApplicationResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'JOB PORTAL';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-check';
    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        $query = JobApplication::where('status', 'pending');
        if (auth()->user() && auth()->user()->user_type !== 'admin') {
            $query->whereHas('jobPost', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }
        $count = $query->count();
        return $count > 0 ? 'NEW ' . $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $query = JobApplication::where('status', 'pending');
        if (auth()->user() && auth()->user()->user_type !== 'admin') {
            $query->whereHas('jobPost', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }
        $count = $query->count();
        return $count > 0 ? $count . ' Job Application(s) pending review' : null;
    }
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        if (auth()->user()->user_type !== 'admin') {
            $query->whereHas('jobPost', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }
        
        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Applicant details')
                ->schema([
                    Select::make('job_post_id')
                        ->relationship('jobPost', 'title')
                        ->disabled()
                        ->required(),
                    Select::make('user_id')
                        ->relationship('user', 'name')
                        ->disabled()
                        ->required(),
                    TextInput::make('email')
                        ->email()
                        ->disabled()
                        ->required(),
                    TextInput::make('phone')
                        ->disabled()
                        ->required(),
                    TextInput::make('portfolio_link')
                        ->disabled()
                        ->url(),
                    Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'reviewed' => 'Reviewed',
                            'accepted' => 'Accepted',
                            'rejected' => 'Rejected',
                        ])
                        ->required()
                        ->default('pending'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('jobPost.title')
                ->label('Job Title')
                ->searchable()
                ->sortable(),
            TextColumn::make('user.name')
                ->label('Applicant')
                ->searchable()
                ->sortable(),
            TextColumn::make('email')
                ->searchable(),
            TextColumn::make('phone')
                ->searchable(),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'pending' => 'warning',
                    'reviewed' => 'info',
                    'accepted' => 'success',
                    'rejected' => 'danger',
                    default => 'gray',
                })
                ->sortable(),
            TextColumn::make('created_at')
                ->label('Applied At')
                ->dateTime()
                ->sortable(),
        ])
        ->actions([
            Action::make('download_cv')
                ->label('View CV')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->url(fn (JobApplication $record) => \Illuminate\Support\Facades\Storage::url($record->cv_path))
                ->openUrlInNewTab(),
            EditAction::make()->slideOver(),
            DeleteAction::make(),
        ])
        ->bulkActions([
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\JobApplicationResource\Pages\ListJobApplications::route('/'),
        ];
    }
}
