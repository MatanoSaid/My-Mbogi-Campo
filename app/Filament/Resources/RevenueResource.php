<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RevenueResource\Pages;
use App\Models\Revenue;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RevenueResource extends Resource
{
    protected static ?string $model = Revenue::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'Event Management';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Revenue Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('event_id')
                        ->relationship('event', 'title')
                        ->label('Event')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->createOptionForm([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\Textarea::make('description'),
                            Forms\Components\DateTimePicker::make('start_date')
                                ->required(),
                        ])
                        ->columnSpanFull(),

                    Forms\Components\Select::make('source_type')
                        ->options([
                            'ticket' => 'Ticket',
                            'sponsorship' => 'Sponsorship',
                            'merchandise' => 'Merchandise',
                            'advertisement' => 'Advertisement',
                            'other' => 'Other',
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('amount')
                        ->numeric()
                        ->prefix('$')
                        ->required(),

                    Forms\Components\DatePicker::make('revenue_date')->required(),

                    Forms\Components\Select::make('payment_method')
                        ->options([
                            'cash' => 'Cash',
                            'card' => 'Card',
                            'mobile_money' => 'Mobile Money',
                            'bank_transfer' => 'Bank Transfer',
                            'cheque' => 'Cheque',
                        ])
                        ->required(),

                    Forms\Components\Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'confirmed' => 'Confirmed',
                            'failed' => 'Failed',
                            'refunded' => 'Refunded',
                        ])
                        ->default('confirmed'),
                ]),

            Forms\Components\Section::make('Associations')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('member_id')
                        ->relationship('member', 'names')
                        ->searchable()
                        ->preload(),

                    Forms\Components\Select::make('attendee_id')
                        ->relationship('attendee', 'name')
                        ->searchable()
                        ->preload(),
                ]),

            Forms\Components\Section::make('Additional Information')
                ->schema([
                    Forms\Components\TextInput::make('reference_number'),
                    Forms\Components\TextInput::make('transaction_id'),
                    Forms\Components\FileUpload::make('receipt')
                        ->directory('receipts')
                        ->disk('public'),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\Toggle::make('is_recurring')->label('Recurring'),
                    Forms\Components\Toggle::make('is_taxable')->label('Taxable')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event.title')
                    ->label('Event')
                    ->sortable()
                    ->searchable()
                    ->url(fn ($record) => $record->event ? EventResource::getUrl('view', [$record->event->id]) : null),

                Tables\Columns\TextColumn::make('source_type')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('amount')
                    ->money('USD')
                    ->sortable(),

                Tables\Columns\TextColumn::make('revenue_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('member.names')
                    ->label('Member')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('attendee.name')
                    ->label('Attendee')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('event_id')
                    ->label('Event')
                    ->relationship('event', 'title')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
            ])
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
            'index' => Pages\ListRevenues::route('/'),
            'create' => Pages\CreateRevenue::route('/create'),
            'edit' => Pages\EditRevenue::route('/{record}/edit'),
            'view' => Pages\ViewRevenue::route('/{record}'),
        ];
    }
}