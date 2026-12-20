<?php

namespace App\Http\Controllers;

use App\Enums\SignupStatus;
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
        $signups = $request->user()->signups()
            ->with('eventRole.event')
            ->get()
            ->sortByDesc(fn ($signup) => $signup->eventRole->event->event_date)
            ->values();

        return view('my.activity', compact('signups'));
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