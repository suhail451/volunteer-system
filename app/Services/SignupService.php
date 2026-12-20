<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Enums\SignupStatus;
use App\Models\Event;
use App\Models\EventRole;
use App\Models\Signup;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class SignupService
{
    /**
     * A volunteer clicks "Sign up" or "Join waitlist".
     * Returns the saved signup (confirmed or waitlisted).
     * Throws a DomainException with a friendly message if a rule is broken.
     */
    public function join(User $user, EventRole $role): Signup
    {
        return DB::transaction(function () use ($user, $role) {

            // [1] Lock this role, so nobody else can change its signups at the same time
            $role = EventRole::whereKey($role->id)->lockForUpdate()->firstOrFail();
            $event = $role->event;

            // [2] The event must be open
            if ($event->status !== EventStatus::Open) {
                throw new DomainException('Signups are not open for this event.');
            }

            // [3] Is the volunteer already in this role?
            $existing = Signup::where('user_id', $user->id)
                ->where('event_role_id', $role->id)
                ->first();

            if ($existing && $existing->status !== SignupStatus::Cancelled) {
                throw new DomainException('You have already signed up for this role.');
            }

            // [4] Does it clash in time with another event they joined?
            $clash = $this->findClash($user, $event);

            if ($clash) {
                throw new DomainException(sprintf(
                    'This clashes with "%s" (%s - %s) that you have already joined.',
                    $clash->title,
                    substr($clash->start_time, 0, 5),
                    substr($clash->end_time, 0, 5)
                ));
            }

            // [5] Is there a free slot? Yes = confirmed, no = waitlisted
            $status = $this->confirmedCount($role) < $role->slot_limit
                ? SignupStatus::Confirmed
                : SignupStatus::Waitlisted;

            $data = [
                'status' => $status,
                'waitlisted_at' => $status === SignupStatus::Waitlisted ? now() : null,
            ];

            // [6] Save it (reuse the old row if they cancelled before)
            if ($existing) {
                $existing->update($data);

                return $existing;
            }

            return Signup::create($data + [
                'user_id' => $user->id,
                'event_role_id' => $role->id,
            ]);
        });
    }

    /**
     * A volunteer clicks "Cancel".
     * If they held a confirmed slot, the first person on the waitlist is promoted.
     */
    public function cancel(Signup $signup): void
    {
        DB::transaction(function () use ($signup) {

            // [7] Lock the role first, same as in join()
            $role = EventRole::whereKey($signup->event_role_id)->lockForUpdate()->firstOrFail();

            // [8] Read the signup again, in case it changed a moment ago
            $signup = Signup::findOrFail($signup->id);

            if ($signup->status === SignupStatus::Cancelled) {
                return;
            }

            if ($role->event->status === EventStatus::Completed) {
                throw new DomainException('This event has finished, so the signup can no longer be cancelled.');
            }

            $wasConfirmed = $signup->status === SignupStatus::Confirmed;

            // [9] Cancel it
            $signup->update([
                'status' => SignupStatus::Cancelled,
                'waitlisted_at' => null,
            ]);

            // [10] A confirmed slot just opened, so promote the next person
            if ($wasConfirmed) {
                $this->promoteNext($role);
            }
        });
    }

    /** How many confirmed volunteers a role has right now. */
    private function confirmedCount(EventRole $role): int
    {
        return Signup::where('event_role_id', $role->id)
            ->where('status', SignupStatus::Confirmed->value)
            ->count();
    }

    /** Move the person who has waited longest from the waitlist to confirmed. */
    private function promoteNext(EventRole $role): void
    {
        if ($this->confirmedCount($role) >= $role->slot_limit) {
            return;
        }

        $next = Signup::where('event_role_id', $role->id)
            ->where('status', SignupStatus::Waitlisted->value)
            ->orderBy('waitlisted_at')
            ->orderBy('id')
            ->first();

        $next?->update([
            'status' => SignupStatus::Confirmed,
            'waitlisted_at' => null,
        ]);
    }

    /** Find an event at an overlapping time where this volunteer is confirmed or waitlisted. */
    private function findClash(User $user, Event $event): ?Event
    {
        return Event::query()
            ->whereDate('event_date', $event->event_date->toDateString())
            ->where('start_time', '<', $event->end_time)
            ->where('end_time', '>', $event->start_time)
            ->whereHas('roles.signups', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->whereIn('status', [
                        SignupStatus::Confirmed->value,
                        SignupStatus::Waitlisted->value,
                    ]);
            })
            ->first();
    }
}