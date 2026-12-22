<?php

namespace App\Http\Controllers;

use App\Enums\SignupStatus;
use App\Models\Attendance;
use App\Models\EventRole;
use App\Models\Signup;
use App\Services\SignupService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SignupController extends Controller
{
    public function __construct(private SignupService $signups)
    {
    }

    public function activity(Request $request): View
    {
        $user = $request->user();

        $signups = $user->signups()
            ->with('eventRole.event')
            ->get()
            ->sortByDesc(fn ($signup) => $signup->eventRole->event->event_date)
            ->values();

        // Hours worked: one attendance record per signup that was marked
        $attendances = Attendance::whereIn('signup_id', $signups->pluck('id'))
            ->with('signup.eventRole.event')
            ->get()
            ->sortByDesc(fn ($attendance) => $attendance->signup->eventRole->event->event_date)
            ->values();

        $certificates = $user->certificates()->with('event')->latest('issued_at')->get();

        $totalHours = (float) $attendances->sum('hours_worked');
        $eventsAttended = $attendances
            ->map(fn ($attendance) => $attendance->signup->eventRole->event_id)
            ->unique()
            ->count();

        return view('my.activity', compact('signups', 'attendances', 'certificates', 'totalHours', 'eventsAttended'));
    }

    public function store(Request $request, EventRole $role): RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return back()->with('error', 'Admin accounts manage events and cannot sign up as volunteers.');
        }

        try {
            $signup = $this->signups->join($request->user(), $role);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($signup->status === SignupStatus::Confirmed) {
            return back()->with('success', 'You are confirmed for ' . $role->name . '.');
        }

        return back()->with('warning', 'This role is full, so you have been added to the waitlist for ' . $role->name . '.');
    }

    public function destroy(Signup $signup): RedirectResponse
    {
        Gate::authorize('cancel', $signup);

        try {
            $this->signups->cancel($signup);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Your signup has been cancelled.');
    }
}