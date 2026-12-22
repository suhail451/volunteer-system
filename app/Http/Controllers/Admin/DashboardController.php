<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Enums\SignupStatus;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\Signup;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'events' => Event::count(),
            'open_events' => Event::where('status', EventStatus::Open->value)->count(),
            'volunteers' => User::where('role', 'volunteer')->count(),
            'confirmed' => Signup::where('status', SignupStatus::Confirmed->value)->count(),
            'waitlisted' => Signup::where('status', SignupStatus::Waitlisted->value)->count(),
            'hours' => (float) Attendance::sum('hours_worked'),
            'certificates' => Certificate::count(),
        ];

        // Every event with its roles, and how many are confirmed or waiting in each role
        $events = Event::with(['roles' => function ($query) {
            $query->withCount([
                'signups as confirmed_count' => fn ($q) => $q->where('status', SignupStatus::Confirmed->value),
                'signups as waitlisted_count' => fn ($q) => $q->where('status', SignupStatus::Waitlisted->value),
            ]);
        }])->orderByDesc('event_date')->get();

        return view('admin.dashboard', compact('stats', 'events'));
    }
} 