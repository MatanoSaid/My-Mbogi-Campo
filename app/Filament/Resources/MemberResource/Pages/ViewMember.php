<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMember extends ViewRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('print_member_details') // Give it a unique name
                ->label('Print Details') // Label for the button
                ->icon('heroicon-o-printer') // Icon for the button
                ->color('success') // Set the button color to green
                ->url(fn ($record) => route('members.print', $record)) // Dynamically generate the URL to your new print route
                ->openUrlInNewTab(), // Crucially, open this URL in a new browser tab
        ];
    }
}