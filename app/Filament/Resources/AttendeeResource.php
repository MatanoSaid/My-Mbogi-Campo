<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendeeResource\Pages;
use App\Models\Attendee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section as FormSection;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TagsInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\Tables\PhoneColumn;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;
use Filament\Navigation\NavigationBadge;

class AttendeeResource extends Resource
{
    protected static ?string $model = Attendee::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Event Management';
    protected static ?string $navigationLabel = 'Attendees';
    protected static ?string $slug = 'attendees';

    // Sidebar badge showing total attendees
    public static function getNavigationBadge(): ?string
    {
        return (string) Attendee::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            FormSection::make('Profile')
                ->schema([
                    FileUpload::make('avatar')
                        ->label('Profile Picture')
                        ->disk('public')
                        ->directory('attendees/avatars')
                        ->visibility('public')
                        ->imageEditor()
                        ->circleCropper()
                        ->columnSpanFull()
                        ->alignCenter(),
                ]),

            FormSection::make('Personal Information')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('gender')
                        ->options([
                            'male' => 'Male',
                            'female' => 'Female',
                            'other' => 'Other',
                        ])
                        ->native(false),
                    Forms\Components\TextInput::make('age')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(120),
                    Forms\Components\TextInput::make('job_title'),
                    Forms\Components\TextInput::make('organization'),
                ]),

            FormSection::make('Contact Information')
                ->columns(2)
                ->schema([
                    PhoneInput::make('phone')
                        ->label('Phone')
                        ->initialCountry('KE')
                        ->separateDialCode(true)
                        ->showFlags()
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL)
                        ->inputNumberFormat(PhoneInputNumberType::E164),
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->maxLength(255),
                ]),

            FormSection::make('Ticket Information')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('ticket_type'),
                    Forms\Components\TextInput::make('ticket_price')->numeric(),
                    Forms\Components\DatePicker::make('registration_date'),
                    Forms\Components\Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'confirmed' => 'Confirmed',
                            'cancelled' => 'Cancelled',
                        ])
                        ->native(false),
                ]),

            FormSection::make('Additional Details')
                ->columns(2)
                ->schema([
                    Textarea::make('notes')->columnSpanFull(),
                    TagsInput::make('interests')->columnSpanFull(),
                    Forms\Components\TextInput::make('dietary_restrictions'),
                    Forms\Components\Toggle::make('requires_accommodation'),
                    Forms\Components\Toggle::make('newsletter_subscription'),
                    Forms\Components\Toggle::make('is_active')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->circular()
                    ->size(40),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                PhoneColumn::make('phone')
                    ->label('Phone')
                    ->displayFormat(PhoneInputNumberType::INTERNATIONAL),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('ticket_type'),
                Tables\Columns\TextColumn::make('ticket_price')->money('usd'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendees::route('/'),
            'create' => Pages\CreateAttendee::route('/create'),
            'edit' => Pages\EditAttendee::route('/{record}/edit'),
        ];
    }
}
