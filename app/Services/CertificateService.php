<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\User;
use DomainException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;

class CertificateService
{
    /**
     * One row per volunteer who has attendance for this event:
     * their total hours, whether they pass the rule, and their certificate (if issued).
     */
    public function report(Event $event): Collection
    {
        $hours = Attendance::query()
            ->join('signups', 'signups.id', '=', 'attendances.signup_id')
            ->join('event_roles', 'event_roles.id', '=', 'signups.event_role_id')
            ->where('event_roles.event_id', $event->id)
            ->selectRaw('signups.user_id as user_id, SUM(attendances.hours_worked) as total_hours')
            ->groupBy('signups.user_id')
            ->pluck('total_hours', 'user_id');

        if ($hours->isEmpty()) {
            return collect();
        }

        $users = User::whereIn('id', $hours->keys())->orderBy('name')->get();
        $certificates = Certificate::where('event_id', $event->id)->get()->keyBy('user_id');

        return $users->map(function (User $user) use ($hours, $certificates, $event) {
            $total = (float) $hours[$user->id];

            return [
                'user' => $user,
                'hours' => $total,
                'eligible' => $total >= (float) $event->min_hours,
                'certificate' => $certificates->get($user->id),
            ];
        });
    }

    /** Issue a certificate, but only if every rule is met. */
    public function issue(User $volunteer, Event $event, User $admin): Certificate
    {
        $row = $this->report($event)->first(fn (array $row) => $row['user']->id === $volunteer->id);

        if (! $row) {
            throw new DomainException('This volunteer has no attendance record for this event.');
        }

        if (! $row['eligible']) {
            throw new DomainException(sprintf(
                '%s worked %s hours, but this event needs at least %s.',
                $volunteer->name,
                number_format($row['hours'], 2),
                number_format((float) $event->min_hours, 2)
            ));
        }

        if ($row['certificate']) {
            throw new DomainException('A certificate has already been issued to this volunteer for this event.');
        }

        try {
            return Certificate::create([
                'user_id' => $volunteer->id,
                'event_id' => $event->id,
                'certificate_no' => $this->makeNumber(),
                'issued_at' => now(),
                'issued_by' => $admin->id,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Two clicks at the same moment: the database refused the second one
            throw new DomainException('A certificate has already been issued to this volunteer for this event.');
        }
    }

        /** Total hours one volunteer worked at one event. */
    public function hoursFor(User $user, Event $event): float
    {
        return (float) Attendance::query()
            ->join('signups', 'signups.id', '=', 'attendances.signup_id')
            ->join('event_roles', 'event_roles.id', '=', 'signups.event_role_id')
            ->where('signups.user_id', $user->id)
            ->where('event_roles.event_id', $event->id)
            ->sum('attendances.hours_worked');
    }

    /** Makes a number like VC-2026-K7M2Q9XA that is not used yet. */
    private function makeNumber(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $number = 'VC-' . now()->year . '-' . $code;
        } while (Certificate::where('certificate_no', $number)->exists());

        return $number;
    }
}