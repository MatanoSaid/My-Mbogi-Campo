<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventType;
use App\Models\Member;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Get events count by month for the past year
        $eventsByMonth = Event::select(
            DB::raw('MONTH(start_date) as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('start_date', '>=', Carbon::now()->subYear())
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->pluck('count', 'month')
        ->toArray();
        
        // Fill in missing months with 0
        $monthlyEventsData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyEventsData[] = $eventsByMonth[$i] ?? 0;
        }
        
        // Get events by type
        $eventsByType = Event::join('event_types', 'events.event_type_id', '=', 'event_types.id')
            ->select('event_types.name', DB::raw('count(*) as count'))
            ->groupBy('event_types.name')
            ->get();
            
        // Get member registration trends
        $memberRegistrations = Member::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', Carbon::now()->subYear())
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->pluck('count', 'month')
        ->toArray();
        
        // Fill in missing months with 0
        $monthlyMembersData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyMembersData[] = $memberRegistrations[$i] ?? 0;
        }
        
        // Get upcoming events by month
        $upcomingEvents = Event::where('start_date', '>=', Carbon::now())
            ->select(
                DB::raw('MONTH(start_date) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();
            
        // Fill in next 6 months
        $upcomingEventsData = [];
        $currentMonth = Carbon::now()->month;
        for ($i = 0; $i < 6; $i++) {
            $month = ($currentMonth + $i - 1) % 12 + 1;
            $upcomingEventsData[] = $upcomingEvents[$month] ?? 0;
        }
        
        return view('admin.analytics', compact(
            'monthlyEventsData', 
            'eventsByType', 
            'monthlyMembersData',
            'upcomingEventsData'
        ));
    }
}