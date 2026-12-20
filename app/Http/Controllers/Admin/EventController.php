<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SignupStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::withCount('roles')->orderByDesc('event_date')->get();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = Event::create($request->validated() + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.events.show', $event)
            ->with('success', 'Event created. Now add roles for it.');
    }

    public function show(Event $event): View
    {
        $event->load(['roles' => function ($query) {
            $query->withCount(['signups as confirmed_count' => function ($q) {
                $q->where('status', SignupStatus::Confirmed->value);
            }]);
        }]);

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('admin.events.show', $event)
            ->with('success', 'Event updated.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->roles()->whereHas('signups')->exists()) {
            return back()->with('error', 'This event already has signups, so it cannot be deleted. Set its status to Closed instead.');
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }
}