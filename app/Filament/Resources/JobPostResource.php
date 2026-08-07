<?php

namespace App\Filament\Resources;

use App\Models\JobPost;
use App\Traits\ModeratesDistrict;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;

class JobPostResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'JOB PORTAL';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $query = JobPost::where('status', 'pending_review');
        $user = auth()->user();
        if ($user && $user->user_type === 'moderator' && $user->district_id) {
            $query->where('district_id', $user->district_id);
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
        $query = JobPost::where('status', 'pending_review');
        $user = auth()->user();
        if ($user && $user->user_type === 'moderator' && $user->district_id) {
            $query->where('district_id', $user->district_id);
        }
        $count = $query->count();
        return $count > 0 ? $count . ' Job Post(s) awaiting review' : null;
    }

                    use ModeratesDistrict;

    
    

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Job Overview')
                ->schema([
                    TextInput::make('title')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                    TextInput::make('slug')->required()->unique(JobPost::class, 'slug', ignoreRecord: true),
                    Select::make('job_category_id')
                        ->relationship('category', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Select::make('employment_status')
                        ->options([
                            'Full-time' => 'Full-time',
                            'Part-time' => 'Part-time',
                            'Contract' => 'Contract',
                            'Internship' => 'Internship',
                        ])
                        ->required(),
                ])->columns(2),

            Section::make('Company Information')
                ->schema([
                    TextInput::make('company_name')->required(),
                    TextInput::make('company_website')->url(),
                    FileUpload::make('company_logo')
                        ->image()
                        ->directory('jobs/logos'),
                ])->columns(2),

            Section::make('Location')
                ->schema([
                    Select::make('division_id')
                        ->relationship('division', 'name')
                        ->reactive()
                        ->afterStateUpdated(fn (callable $set) => $set('district_id', null)),
                    Select::make('district_id')
                        ->relationship('district', 'name', fn ($get) => \App\Models\District::where('division_id', $get('division_id')))
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(fn (callable $set) => $set('upazila_id', null)),
                    Select::make('upazila_id')
                        ->relationship('upazila', 'name', fn ($get) => \App\Models\Upazila::where('district_id', $get('district_id')))
                        ->required(),
                ])->columns(3),

            Section::make('Application & Contact')
                ->schema([
                    TextInput::make('apply_link')->url()->placeholder('https://...'),
                    TextInput::make('contact_email')->email(),
                    TextInput::make('contact_phone')->tel(),
                    Toggle::make('requires_cv')->label('Requires CV Upload'),
                ])->columns(2),

            Section::make('Details & Requirements')
                ->schema([
                    RichEditor::make('description')->required()->columnSpanFull(),
                    RichEditor::make('requirements')->columnSpanFull(),
                    RichEditor::make('benefits')->columnSpanFull(),
                    TextInput::make('salary_range')->placeholder('e.g. 20,000 - 30,000 BDT'),
                    TextInput::make('experience_required')->placeholder('e.g. 2+ Years'),
                    TextInput::make('education_required')->placeholder('e.g. Bachelor in CSE'),
                    DatePicker::make('application_deadline')->required(),
                ])->columns(2),

            Section::make('Status')
                ->schema([
                    Select::make('status')
                        ->options([
                            'pending_review' => 'Pending Review',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                            'suspended' => 'Suspended',
                            'expired' => 'Expired',
                        ])
                        ->required()
                        ->default('pending_review'),
                    Toggle::make('is_featured'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('company_logo')->circular(),
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('company_name')->searchable(),
            TextColumn::make('category.name'),
            TextColumn::make('division.name')->label('Division'),
            TextColumn::make('district.name')->label('District'),
            TextColumn::make('upazila.name')->label('Upazila'),
            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'approved' => 'success',
                    'pending_review' => 'warning',
                    'rejected', 'suspended', 'expired' => 'danger',
                    default => 'gray',
                }),
            TextColumn::make('application_deadline')->date()->sortable(),
        ])
        ->actions([
            \Filament\Actions\EditAction::make(),
            \Filament\Actions\Action::make('approve')
                ->label('Approve')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->visible(fn (JobPost $record) => $record->status === 'pending_review')
                ->action(function (JobPost $record) {
                    $record->update(['status' => 'approved']);
                    $record->user->notify(new \App\Notifications\JobStatusUpdatedNotification($record));
                }),
            \Filament\Actions\Action::make('reject')
                ->label('Reject')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->visible(fn (JobPost $record) => $record->status === 'pending_review')
                ->action(function (JobPost $record) {
                    $record->update(['status' => 'rejected']);
                    $record->user->notify(new \App\Notifications\JobStatusUpdatedNotification($record));
                }),
            \Filament\Actions\Action::make('suspend')
                ->label('Suspend')
                ->color('warning')
                ->icon('heroicon-o-pause-circle')
                ->visible(fn (JobPost $record) => $record->status === 'approved')
                ->action(function (JobPost $record) {
                    $record->update(['status' => 'suspended']);
                    $record->user->notify(new \App\Notifications\JobStatusUpdatedNotification($record));
                }),
        ])
        ->bulkActions([
            \Filament\Actions\BulkActionGroup::make([
                \Filament\Actions\DeleteBulkAction::make(),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\JobPostResource\Pages\ListJobPosts::route('/'),
            'create' => \App\Filament\Resources\JobPostResource\Pages\CreateJobPost::route('/create'),
            'edit' => \App\Filament\Resources\JobPostResource\Pages\EditJobPost::route('/{record}/edit'),
        ];
    }
}
