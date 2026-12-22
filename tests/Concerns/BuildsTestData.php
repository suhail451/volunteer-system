<?php

namespace Tests\Concerns;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\EventRole;
use App\Models\User;

trait BuildsTestData
{
    protected function makeUser(string $role = 'volunteer'): User
    {
        static $counter = 0;
        $counter++;

        return User::create([
            'name' => ucfirst($role) . ' ' . $counter,
            'email' => $role . $counter . '@test.com',
            'password' => 'password',
            'role' => $role,
            'student_id' => strtoupper($role) . '-' . $counter,
            'department' => 'Testing',
        ]);
    }

    protected function makeEvent(array $overrides = []): Event
    {
        $admin = User::where('role', 'admin')->first() ?? $this->makeUser('admin');

        return Event::create(array_merge([
            'title' => 'Test Event',
            'description' => 'Test description',
            'venue' => 'Test Hall',
            'event_date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '14:00',
            'status' => EventStatus::Open,
            'min_hours' => 3,
            'created_by' => $admin->id,
        ], $overrides));
    }

    protected function makeRole(Event $event, int $slots = 2, string $name = 'Desk'): EventRole
    {
        return $event->roles()->create([
            'name' => $name,
            'slot_limit' => $slots,
        ]);
    }
}