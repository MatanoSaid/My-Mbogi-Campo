<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\EventResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewEvent extends ViewRecord
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            // The "Print Details" action, opening a new tab to your defined route
            Actions\Action::make('print_event_details')
                ->label('Print Details')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url(fn ($record) => route('events.print', $record))
                ->openUrlInNewTab(),
        ];
    }

    /**
     * Defines the custom Blade view for the main content area of this page.
     * This method tells Filament to use your 'resources/views/filament/resources/event-resource/pages/view-event.blade.php' file.
     */
    protected function getContentView(): \Illuminate\Contracts\View\View
    {
        // The `$record` variable (the current Event model instance) is automatically
        // passed to this Blade view for you to use.
        return view('filament.resources.event-resource.pages.view-event');
    }
}