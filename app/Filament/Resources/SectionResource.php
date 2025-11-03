<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SectionResource\Pages;
use App\Models\Section;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SectionResource extends Resource
{
    protected static ?string $model = Section::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Homepage Sections';
    protected static ?string $pluralLabel = 'Homepage Sections';
    protected static ?string $slug = 'sections';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Section Name')
                    ->required(),

                Forms\Components\Select::make('type')
                    ->label('Section Type')
                    ->required()
                    ->options([
                        'popular' => 'Popular Recipes',
                        'latest'  => 'Latest Recipes',
                        'category'=> 'Category Based',
                    ])
                    ->live(),

                Forms\Components\Select::make('category_slug')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->required(fn (Forms\Get $get) => $get('type') === 'category')
                    ->visible(fn (Forms\Get $get) => $get('type') === 'category'),

                Forms\Components\FileUpload::make('image')
                    ->label('Section Image')
                    ->image()
                    ->disk('public')
                    ->directory('sections')
                    ->imagePreviewHeight('200')
                    ->loadingIndicatorPosition('left')
                    ->panelLayout('integrated')
                    ->removeUploadedFileButtonPosition('right')
                    ->uploadButtonPosition('left')
                    ->required(),

                Forms\Components\Toggle::make('visible')
                    ->label('Show on Homepage')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Preview')
                    ->circular()
                    ->size(60),

                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\BadgeColumn::make('type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'popular',
                        'success' => 'latest',
                        'warning' => 'category',
                    ])
                    ->sortable(),

                Tables\Columns\IconColumn::make('visible')
                    ->label('Visible')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y'),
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
            'index'  => Pages\ListSections::route('/'),
            'create' => Pages\CreateSection::route('/create'),
            'edit'   => Pages\EditSection::route('/{record}/edit'),
        ];
    }
}
