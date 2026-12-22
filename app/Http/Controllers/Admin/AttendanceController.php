<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SignupStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceRequest;
use App\Models\Event;
use App\Models\Signup;
use App\Services\AttendanceService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(private AttendanceService $attendance)
    {
    }

    public function index(Event $event): View
    {
        $event->load(['roles' => function ($query) {
            $query->with(['signups' => function ($q) {
                $q->where('status', SignupStatus::Confirmed->value)
                    ->with(['user', 'attendance'])
                    ->orderBy('id');
            }]);
        }]);

        return view('admin.attendance.index', compact('event'));
    }

    public function store(AttendanceRequest $request, Signup $signup): RedirectResponse
    {
        try {
            $this->attendance->record(
                $signup,
                $request->validated('check_in'),
                $request->validated('check_out'),
                $request->user()
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Attendance saved for ' . $signup->user->name . '.');
    }
}