<?php
namespace App\Filament\Resources;
use App\Filament\Resources\MemberResource\Pages;
use App\Models\Member;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\Tables\PhoneColumn;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Forms\Components\Section as FormSection;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use App\Services\OnfonSmsService;
use App\Jobs\SendBulkMemberSms;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Members';
    protected static ?string $modelLabel = 'Member';
    protected static ?string $slug = 'members';

    public static function form(Form $form): Form
    {
        return $form->schema([
            FormSection::make('Personal Information')
                ->columns(2)
                ->schema([
                    FileUpload::make('avatar')
                        ->label('Profile Picture')
                        ->disk('public')
                        ->directory('avatars')
                        ->visibility('public')
                        ->image()
                        ->imageEditor()
                        ->circleCropper()
                        ->columnSpanFull()
                        ->alignCenter()
                        ->maxSize(2048)
                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif']),
                    Forms\Components\TextInput::make('names')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),
                    Forms\Components\TextInput::make('id_number')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->columnSpan(1),
                    Forms\Components\Select::make('gender')
                        ->required()
                        ->options([
                            'male' => 'Male',
                            'female' => 'Female',
                            'other' => 'Other'
                        ])
                        ->columnSpan(1)
                        ->native(false),
                    Forms\Components\TextInput::make('age')
                        ->numeric()
                        ->required()
                        ->minValue(18)
                        ->columnSpan(1)
                ]),
            FormSection::make('Contact Information')
                ->columns(2)
                ->schema([
                    PhoneInput::make('phone')
                        ->required()
                        ->initialCountry('KE')
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL)
                        ->formatOnDisplay(true)
                        ->showFlags()
                        ->columnSpan(1)
                        ->displayNumberFormat(PhoneInputNumberType::E164)
                        ->separateDialCode('true')
                        ->inputNumberFormat(PhoneInputNumberType::E164),
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->columnSpan(1),
                    Forms\Components\TextInput::make('location')
                        ->required()
                        ->columnSpan(1),
                    PhoneInput::make('emergency_contact')
                        ->label('Emergency Phone')
                        ->displayNumberFormat(PhoneInputNumberType::INTERNATIONAL)
                        ->showFlags()
                        ->columnSpan(1)
                        ->displayNumberFormat(PhoneInputNumberType::E164)
                        ->separateDialCode('true')
                        ->inputNumberFormat(PhoneInputNumberType::E164)
                ]),
            FormSection::make('Membership Details')
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('joined_date')
                        ->required()
                        ->columnSpan(1),
                    Forms\Components\Select::make('membership_type')
                        ->options([
                            'regular' => 'Regular',
                            'premium' => 'Premium',
                            'vip' => 'VIP'
                        ])
                        ->columnSpan(1)
                        ->native(false),
                    Forms\Components\TextInput::make('membership_id')
                        ->unique(ignoreRecord: true)
                        ->columnSpan(1),
                    Forms\Components\Toggle::make('is_active')
                        ->default(true)
                        ->columnSpan(1)
                ]),
            FormSection::make('Additional Information')
                ->columns(2)
                ->schema([
                    Textarea::make('bio')
                        ->label('Biography')
                        ->maxLength(500)
                        ->columnSpanFull(),
                    TagsInput::make('skills')
                        ->label('Skills')
                        ->columnSpanFull(),
                    Forms\Components\Select::make('preferred_language')
                        ->options(['English', 'Swahili', 'French'])
                        ->columnSpan(1)
                        ->native(false),
                    Forms\Components\TextInput::make('occupation')
                        ->columnSpan(1)
                ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->label('Photo')
                    ->getStateUsing(function ($record) {
                        if (empty($record->avatar)) {
                            // Generate a default avatar with member's name
                            return 'https://ui-avatars.com/api/?name=' . urlencode($record->names) . '&color=7F9CF5&background=EBF4FF';
                        }
                        
                        // If it's already a full URL, return it as is
                        if (filter_var($record->avatar, FILTER_VALIDATE_URL)) {
                            return $record->avatar;
                        }
                        
                        // Otherwise, get the URL from the storage disk
                        return Storage::disk('public')->url($record->avatar);
                    })
                    ->circular()
                    ->size(40),
                Tables\Columns\TextColumn::make('names')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('id_number')
                    ->label('ID Number')
                    ->searchable(),
                PhoneColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->displayFormat(PhoneInputNumberType::INTERNATIONAL),
                Tables\Columns\TextColumn::make('membership_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'regular' => 'gray',
                        'premium' => 'warning',
                        'vip' => 'success',
                    }),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Joined')
                    ->dateTime('d M Y')
                    ->sortable()
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('membership_type')
                    ->options([
                        'regular' => 'Regular',
                        'premium' => 'Premium',
                        'vip' => 'VIP'
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status')
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Action::make('sendSms')
                        ->label('Send SMS')
                        ->icon('heroicon-o-chat-bubble-left')
                        ->form([
                            Textarea::make('message')
                                ->required()
                                ->maxLength(320)
                                ->placeholder('Enter your message here...')
                        ])
                        ->action(function (Member $record, array $data, OnfonSmsService $smsService) {
                            try {
                                $smsService->sendSms($record->phone, $data['message']);
                                Notification::make()
                                    ->title('SMS Sent')
                                    ->body('Message successfully sent to member')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('SMS Failed')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        })
                ])
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    ExportBulkAction::make(),
                    Tables\Actions\BulkAction::make('sendBulkSms')
                        ->label('Send Bulk SMS')
                        ->icon('heroicon-o-envelope')
                        ->form([
                            Textarea::make('message')
                                ->required()
                                ->maxLength(320)
                                ->placeholder('Enter your message here...')
                        ])
                        ->action(function (\Illuminate\Support\Collection $records, array $data) {
                            SendBulkMemberSms::dispatch($records->pluck('id')->toArray(), $data['message']);
                            Notification::make()
                                ->title('Bulk SMS Queued')
                                ->body('Messages will be sent in the background')
                                ->success()
                                ->send();
                        })
                ]),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Export Members')
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembers::route('/'),
            'create' => Pages\CreateMember::route('/create'),
            'view' => Pages\ViewMember::route('/{record}'),
            'edit' => Pages\EditMember::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}