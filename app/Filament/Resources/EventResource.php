<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use App\Models\Member;
use App\Models\EventType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationLabel = 'Events';
    protected static ?string $modelLabel = 'Event';
    protected static ?string $slug = 'events';
    protected static ?string $navigationGroup = 'Event Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Event Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),

                    RichEditor::make('description')
                        ->maxLength(65535)
                        ->toolbarButtons([
                            'blockquote', 'bold', 'bulletList', 'codeBlock',
                            'h2', 'h3', 'italic', 'link', 'orderedList',
                            'redo', 'strike', 'undo',
                        ])
                        ->columnSpanFull(),

                    DateTimePicker::make('start_date')
                        ->required()
                        ->native(false)
                        ->seconds(false)
                        ->minDate(now())
                        ->afterOrEqual('now')
                        ->columnSpan(1),

                    DateTimePicker::make('end_date')
                        ->nullable()
                        ->native(false)
                        ->seconds(false)
                        ->afterOrEqual('start_date')
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('location')
                        ->maxLength(255)
                        ->columnSpan(1),

                    Select::make('organizer_id')
                        ->label('Organizer')
                        ->options(
                            Member::query()
                                ->orderBy('names')
                                ->pluck('names', 'id')
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpan(1),

                    Select::make('event_type_id')
                        ->label('Event Type')
                        ->options(
                            EventType::query()
                                ->orderBy('name')
                                ->pluck('name', 'id')
                        )
                        ->searchable()
                        ->preload()
                        ->createOptionForm([
                            Forms\Components\TextInput::make('name')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\Textarea::make('description')
                                ->maxLength(65535),
                            Forms\Components\ColorPicker::make('color')
                                ->default('#3b82f6'),
                            Forms\Components\Select::make('icon')
                                ->options([
                                    'heroicon-o-calendar' => 'Calendar',
                                    'heroicon-o-ticket' => 'Ticket',
                                    'heroicon-o-users' => 'Users',
                                    'heroicon-o-megaphone' => 'Announcement',
                                    'heroicon-o-gift' => 'Gift',
                                ])
                                ->required(),
                        ])
                        ->createOptionUsing(function (array $data) {
                            return EventType::create($data)->id;
                        })
                        ->columnSpan(1),

                    Select::make('status')
                        ->options([
                            'draft' => 'Draft',
                            'published' => 'Published',
                            'cancelled' => 'Cancelled',
                            'completed' => 'Completed',
                        ])
                        ->default('draft')
                        ->native(false)
                        ->required()
                        ->columnSpan(1),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('eventType.name')
                    ->label('Type')
                    ->sortable()
                    ->searchable()
                    ->color(fn (Event $record) => $record->eventType?->color)
                    ->icon(fn (Event $record) => $record->eventType?->icon),

                Tables\Columns\TextColumn::make('start_date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->dateTime('d M Y, h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('location')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('organizer.names')
                    ->label('Organizer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                        'danger' => 'cancelled',
                        'info' => 'completed',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y, h:i A')
                    ->label('Created At')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'cancelled' => 'Cancelled',
                        'completed' => 'Completed',
                    ])
                    ->label('Filter by Status'),

                Tables\Filters\SelectFilter::make('event_type_id')
                    ->label('Event Type')
                    ->relationship('eventType', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('upcoming_events')
                    ->query(fn (Builder $query): Builder => $query->where('start_date', '>=', now()))
                    ->label('Show Upcoming Only')
                    ->toggle(),
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
                ExportBulkAction::make()->label('Export Selected'),
            ])
            ->headerActions([
                ExportAction::make()->label('Export All Events'),
                Tables\Actions\CreateAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'view' => Pages\ViewEvent::route('/{record}'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}