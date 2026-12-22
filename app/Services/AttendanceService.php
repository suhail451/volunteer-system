<?php

namespace App\Services;

use App\Enums\SignupStatus;
use App\Models\Attendance;
use App\Models\Signup;
use App\Models\User;
use Carbon\Carbon;
use DomainException;

class AttendanceService
{
    /**
     * Save check-in and check-out for one confirmed volunteer.
     * Hours are calculated here, never typed by hand.
     */
    public function record(Signup $signup, string $checkIn, string $checkOut, User $admin): Attendance
    {
        if ($signup->status !== SignupStatus::Confirmed) {
            throw new DomainException('Attendance can only be recorded for confirmed volunteers.');
        }

        $date = $signup->eventRole->event->event_date->toDateString();

        $in = Carbon::parse($date . ' ' . $checkIn);
        $out = Carbon::parse($date . ' ' . $checkOut);

        $hours = round(abs($in->diffInMinutes($out)) / 60, 2);

        return Attendance::updateOrCreate(
            ['signup_id' => $signup->id],
            [
                'check_in' => $in,
                'check_out' => $out,
                'hours_worked' => $hours,
                'marked_by' => $admin->id,
            ]
        );
    }
}