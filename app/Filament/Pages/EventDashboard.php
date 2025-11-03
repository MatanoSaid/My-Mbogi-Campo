<?php

namespace App\Filament\Pages;

use App\Models\Event;
use App\Models\Member;
use App\Models\EventType;
use Filament\Pages\Page;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ColorPicker;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EventDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static string $view = 'filament.pages.event-dashboard';

    public $events;
    public $eventTypes;
    public $selectedType = null;
    public $totalEvents;
    public $upcomingEvents;
    public $eventTypesCount;
    public $weeklyEvents;
    public $eventTypesWithCount;
    
    // Event Form properties
    public $eventTitle;
    public $description;
    public $start_date;
    public $end_date;
    public $location;
    public $organizer_id;
    public $event_type_id;
    public $status = 'draft';
    public $isEditing = false;
    public $editId = null;

    // Event Type Form properties
    public $eventTypeName;
    public $eventTypeDescription;
    public $eventTypeColor = '#3b82f6';
    public $eventTypeIcon = 'heroicon-o-calendar';
    public $showEventTypeForm = false;

    // Filter properties
    public $search = '';
    public $startDate = '';
    public $endDate = '';

    public static function getNavigationLabel(): string
    {
        return 'Event Dashboard';
    }

    public function getTitle(): string
    {
        return 'Event Dashboard';
    }

    public function mount(): void
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        try {
            $this->eventTypes = EventType::all();
            $this->totalEvents = Event::count();
            $this->upcomingEvents = Event::where('start_date', '>=', now())->count();
            $this->eventTypesCount = EventType::count();
            $this->weeklyEvents = Event::whereBetween('start_date', [now(), now()->copy()->addWeek()])->get();
            $this->eventTypesWithCount = EventType::withCount('events')->get();
            $this->loadEvents();
        } catch (\Exception $e) {
            Log::error('Error loading dashboard data: ' . $e->getMessage());
            $this->events = collect();
        }
    }

    public function updatedSelectedType(): void
    {
        $this->loadEvents();
    }

    public function updated()
    {
        // Reload events when filter properties change
        if (in_array($this->getPropertyName(), ['search', 'selectedType', 'startDate', 'endDate'])) {
            $this->loadEvents();
        }
    }

    public function loadEvents(): void
    {
        try {
            $query = Event::with(['eventType', 'organizer'])->orderBy('start_date', 'desc');

            // Apply filters
            if ($this->selectedType) {
                $query->where('event_type_id', $this->selectedType);
            }

            if ($this->search) {
                $query->where('title', 'like', '%' . $this->search . '%');
            }

            if ($this->startDate) {
                $query->where('start_date', '>=', $this->startDate);
            }

            if ($this->endDate) {
                $query->where('end_date', '<=', $this->endDate);
            }

            $this->events = $query->take(100)->get();
        } catch (\Exception $e) {
            Log::error('Error loading events: ' . $e->getMessage());
            $this->events = collect();
        }
    }

    public function resetFilters()
    {
        $this->reset(['search', 'selectedType', 'startDate', 'endDate']);
        $this->loadEvents();
    }
    
    public function createEvent()
    {
        $this->validate([
            'eventTitle' => 'required|max:255',
            'start_date' => 'required|date|after_or_equal:now',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'organizer_id' => 'required|exists:members,id',
            'event_type_id' => 'required|exists:event_types,id',
            'status' => 'required|in:draft,published,cancelled,completed',
        ]);
        
        try {
            if ($this->isEditing) {
                $event = Event::findOrFail($this->editId);
                $event->update([
                    'title' => $this->eventTitle,
                    'description' => $this->description,
                    'start_date' => $this->start_date,
                    'end_date' => $this->end_date,
                    'location' => $this->location,
                    'organizer_id' => $this->organizer_id,
                    'event_type_id' => $this->event_type_id,
                    'status' => $this->status,
                ]);
                
                session()->flash('success', 'Event updated successfully!');
            } else {
                Event::create([
                    'title' => $this->eventTitle,
                    'description' => $this->description,
                    'start_date' => $this->start_date,
                    'end_date' => $this->end_date,
                    'location' => $this->location,
                    'organizer_id' => $this->organizer_id,
                    'event_type_id' => $this->event_type_id,
                    'status' => $this->status,
                ]);
                
                session()->flash('success', 'Event created successfully!');
            }
            
            $this->resetEventForm();
            $this->loadData();
            
        } catch (\Exception $e) {
            Log::error('Error saving event: ' . $e->getMessage());
            session()->flash('error', 'Error saving event: ' . $e->getMessage());
        }
    }
    
    public function createEventType()
    {
        $this->validate([
            'eventTypeName' => 'required|max:255|unique:event_types,name',
            'eventTypeColor' => 'required',
            'eventTypeIcon' => 'required',
        ]);
        
        try {
            EventType::create([
                'name' => $this->eventTypeName,
                'description' => $this->eventTypeDescription,
                'color' => $this->eventTypeColor,
                'icon' => $this->eventTypeIcon,
            ]);
            
            session()->flash('success', 'Event type created successfully!');
            $this->resetEventTypeForm();
            $this->loadData();
            
        } catch (\Exception $e) {
            Log::error('Error saving event type: ' . $e->getMessage());
            session()->flash('error', 'Error saving event type: ' . $e->getMessage());
        }
    }
    
    public function editEvent($id)
    {
        try {
            $event = Event::findOrFail($id);
            
            $this->eventTitle = $event->title;
            $this->description = $event->description;
            $this->start_date = $event->start_date->format('Y-m-d\TH:i');
            $this->end_date = $event->end_date ? $event->end_date->format('Y-m-d\TH:i') : null;
            $this->location = $event->location;
            $this->organizer_id = $event->organizer_id;
            $this->event_type_id = $event->event_type_id;
            $this->status = $event->status;
            $this->isEditing = true;
            $this->editId = $id;
            
        } catch (\Exception $e) {
            Log::error('Error loading event for edit: ' . $e->getMessage());
            session()->flash('error', 'Error loading event: ' . $e->getMessage());
        }
    }
    
    public function deleteEvent($id)
    {
        try {
            $event = Event::findOrFail($id);
            $event->delete();
            
            session()->flash('success', 'Event deleted successfully!');
            $this->loadData();
            
        } catch (\Exception $e) {
            Log::error('Error deleting event: ' . $e->getMessage());
            session()->flash('error', 'Error deleting event: ' . $e->getMessage());
        }
    }
    
    public function resetEventForm()
    {
        $this->reset([
            'eventTitle', 'description', 'start_date', 'end_date',
            'location', 'organizer_id', 'event_type_id', 'status',
            'isEditing', 'editId'
        ]);
    }
    
    public function resetEventTypeForm()
    {
        $this->reset([
            'eventTypeName', 'eventTypeDescription', 
            'eventTypeColor', 'eventTypeIcon',
            'showEventTypeForm'
        ]);
        $this->eventTypeColor = '#3b82f6';
        $this->eventTypeIcon = 'heroicon-o-calendar';
    }
    
    public function cancelEdit()
    {
        $this->resetEventForm();
    }
    
    public function cancelEventTypeForm()
    {
        $this->resetEventTypeForm();
    }
}