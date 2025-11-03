<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventExportController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $fileName = 'events-' . Carbon::now()->format('Y-m-d') . '.csv';
        
        $events = Event::query()
            ->when($request->search, fn($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->when($request->type, fn($q) => $q->where('event_type_id', $request->type))
            ->when($request->start_date, fn($q) => $q->where('start_date', '>=', $request->start_date))
            ->when($request->end_date, fn($q) => $q->where('end_date', '<=', $request->end_date))
            ->with(['eventType', 'organizer'])
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = [
            'ID', 
            'Title', 
            'Description', 
            'Start Date', 
            'End Date', 
            'Location', 
            'Event Type', 
            'Organizer', 
            'Status', 
            'Created At'
        ];

        $callback = function() use ($events, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($events as $event) {
                fputcsv($file, [
                    $event->id,
                    $event->title,
                    strip_tags($event->description),
                    $event->start_date,
                    $event->end_date,
                    $event->location,
                    $event->eventType->name ?? 'N/A',
                    $event->organizer->names ?? 'N/A',
                    $event->status,
                    $event->created_at,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
