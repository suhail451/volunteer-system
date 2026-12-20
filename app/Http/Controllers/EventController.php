<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Enums\SignupStatus;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $events = Event::where('status', '!=', EventStatus::Draft->value)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('venue', 'like', '%' . $search . '%');
                });
            })
            ->withCount('roles')
            ->withSum('roles as total_slots', 'slot_limit')
            ->orderByRaw("CASE status WHEN 'open' THEN 0 WHEN 'closed' THEN 1 ELSE 2 END")
            ->orderBy('event_date')
            ->get();

        return view('events.index', compact('events', 'search'));
    }

    public function show(Request $request, Event $event): View
    {
        abort_if($event->status === EventStatus::Draft, 404);

        $event->load(['roles' => function ($query) {
            $query->withCount(['signups as confirmed_count' => function ($q) {
                $q->where('status', SignupStatus::Confirmed->value);
            }]);
        }]);

        // The logged-in volunteer's own signups for this event, keyed by role id
        $mySignups = $request->user()
            ? $request->user()->signups()
                ->whereIn('event_role_id', $event->roles->pluck('id'))
                ->get()
                ->keyBy('event_role_id')
            : collect();

        return view('events.show', compact('event', 'mySignups'));
    }
}