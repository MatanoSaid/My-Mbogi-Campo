<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Blade;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\ActionSize;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('User Information')
                    ->description('Basic user details')
                    ->icon('heroicon-o-user-circle')
                    ->schema([
                        Forms\Components\FileUpload::make('avatar')
                            ->label('Profile Picture')
                            ->avatar()
                            ->image()
                            ->directory('avatars')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth('300')
                            ->imageResizeTargetHeight('300')
                            ->columnSpanFull()
                            ->alignCenter(),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('MR.MG')
                            ->prefixIcon('heroicon-o-user'),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('john@example.com')
                            ->prefixIcon('heroicon-o-envelope'),

                        Forms\Components\DateTimePicker::make('email_verified_at')
                            ->label('Email Verified Date')
                            ->displayFormat('M d, Y h:i A'),

                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255)
                            ->placeholder('••••••••')
                            ->prefixIcon('heroicon-o-lock-closed'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Additional Information')
                    ->description('Optional user details')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active Account')
                            ->default(true)
                            ->inline(false),

                        Forms\Components\Select::make('role')
                            ->options([
                                'user' => 'User',
                                'admin' => 'Administrator',
                                'moderator' => 'Moderator',
                            ])
                            ->default('user')
                            ->native(false),
                    ])
                    ->columns(2)
                    ->collapsed()
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Grid::make()
                    ->columns(1)
                    ->schema([
                        Tables\Columns\Layout\Split::make([
                            // Avatar column
                            Tables\Columns\Layout\Stack::make([
                                Tables\Columns\ImageColumn::make('avatar')
                                    ->label('')
                                    ->width('80px')
                                    ->height('80px')
                                    ->grow(false)
                                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&color=FFFFFF&background=6366F1&size=128')
                                    ->extraImgAttributes([
                                        'class' => 'rounded-xl object-cover border-2 border-primary-200 shadow-md'
                                    ]),
                            ])
                            ->alignCenter()
                            ->grow(false),

                            // User info column
                            Tables\Columns\Layout\Stack::make([
                                // Name and verification status
                                Tables\Columns\Layout\Split::make([
                                    Tables\Columns\TextColumn::make('name')
                                        ->weight(FontWeight::Bold)
                                        ->size(Tables\Columns\TextColumn\TextColumnSize::Large)
                                        ->searchable()
                                        ->sortable(),

                                    Tables\Columns\IconColumn::make('email_verified_at')
                                        ->label('')
                                        ->icon('heroicon-o-check-badge')
                                        ->color('success')
                                        ->size('sm')
                                        ->tooltip('Email Verified')
                                        ->grow(false),
                                ]),

                                // Email
                                Tables\Columns\TextColumn::make('email')
                                    ->icon('heroicon-o-envelope')
                                    ->color('gray')
                                    ->size(Tables\Columns\TextColumn\TextColumnSize::Small)
                                    ->copyable()
                                    ->copyMessage('Email copied!')
                                    ->copyMessageDuration(1500),

                                // Role and status
                                Tables\Columns\Layout\Split::make([
                                    Tables\Columns\TextColumn::make('role')
                                        ->badge()
                                        ->color(fn (string $state): string => match ($state) {
                                            'admin' => 'danger',
                                            'moderator' => 'warning',
                                            default => 'primary',
                                        })
                                        ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                                    Tables\Columns\IconColumn::make('is_active')
                                        ->label('Status')
                                        ->boolean()
                                        ->trueIcon('heroicon-o-check-circle')
                                        ->falseIcon('heroicon-o-x-circle')
                                        ->trueColor('success')
                                        ->falseColor('danger')
                                        ->grow(false),
                                ]),

                                // Member since
                                Tables\Columns\TextColumn::make('created_at')
                                    ->label('Member Since')
                                    ->date('M j, Y')
                                    ->icon('heroicon-o-calendar')
                                    ->color('gray')
                                    ->size(Tables\Columns\TextColumn\TextColumnSize::Small)
                                    ->sortable(),

                                // Action buttons (using Filament's built-in actions)
                                Tables\Columns\TextColumn::make('actions')
                                    ->label('')
                                    ->html()
                                    ->default(function (User $record) {
                                        return view('filament.tables.user-actions', ['record' => $record]);
                                    }),
                            ])
                            ->space(2),
                        ])
                        ->extraAttributes([
                            'class' => 'p-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow'
                        ]),
                    ]),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->filters([
                Tables\Filters\Filter::make('verified')
                    ->label('Verified Users')
                    ->query(fn ($query) => $query->whereNotNull('email_verified_at'))
                    ->toggle(),

                Tables\Filters\Filter::make('recent')
                    ->label('Recent Users')
                    ->query(fn ($query) => $query->where('created_at', '>', now()->subDays(30)))
                    ->toggle(),

                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'user' => 'User',
                        'admin' => 'Admin',
                        'moderator' => 'Moderator',
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->icon('heroicon-o-eye')
                        ->color('primary'),

                    Tables\Actions\EditAction::make()
                        ->icon('heroicon-o-pencil')
                        ->color('gray'),

                    Tables\Actions\DeleteAction::make()
                        ->icon('heroicon-o-trash')
                        ->color('danger'),
                ])
                ->label('Actions')
                ->icon('heroicon-o-cog-6-tooth')
                ->size(ActionSize::Small)
                ->color('primary')
                ->button(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation(),

                    Tables\Actions\BulkAction::make('markVerified')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->label('Mark as Verified')
                        ->action(fn ($records) => $records->each->update(['email_verified_at' => now()])),
                ]),
            ])
            ->emptyStateHeading('No users yet')
            ->emptyStateDescription('Create your first user to get started.')
            ->emptyStateIcon('heroicon-o-user-group')
            ->emptyStateActions([
                Tables\Actions\Action::make('create')
                    ->label('Create user')
                    ->url(static::getUrl('create'))
                    ->icon('heroicon-o-plus')
                    ->button(),
            ])
            ->deferLoading()
            ->persistFiltersInSession();
    }

    public static function getRelations(): array
    {
        return [
            // Add relations here if needed
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\UserResource\Pages\ListUsers::route('/'),
            'create' => \App\Filament\Resources\UserResource\Pages\CreateUser::route('/create'),
            'edit' => \App\Filament\Resources\UserResource\Pages\EditUser::route('/{record}/edit'),
            'view' => \App\Filament\Resources\UserResource\Pages\ViewUser::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return static::getModel()::count() > 10 ? 'success' : 'primary';
    }
}