<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Enums\SignupStatus;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventRole;
use App\Models\Signup;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoEventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $volunteers = User::where('role', 'volunteer')->orderBy('id')->get();

        // 1. Completed event with attendance records (for the certificate demo)
        $past = Event::create([
            'title' => 'Orientation Day 2026',
            'description' => 'Welcome event for new students.',
            'venue' => 'Shahnawaz Auditorium',
            'event_date' => now()->subDays(10)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '13:00',
            'status' => EventStatus::Completed,
            'min_hours' => 3,
            'created_by' => $admin->id,
        ]);

        $desk = EventRole::create(['event_id' => $past->id, 'name' => 'Registration Desk', 'description' => 'Welcome and register guests', 'slot_limit' => 3]);
        $logistics = EventRole::create(['event_id' => $past->id, 'name' => 'Logistics', 'description' => 'Setup and cleanup', 'slot_limit' => 2]);

        $roles = [$desk, $desk, $logistics, $logistics];
        $hours = [4, 4, 3.5, 1];

        foreach ([0, 1, 2, 3] as $i) {
            $signup = Signup::create([
                'user_id' => $volunteers[$i]->id,
                'event_role_id' => $roles[$i]->id,
                'status' => SignupStatus::Confirmed,
            ]);

            $in = $past->startsAt();
            Attendance::create([
                'signup_id' => $signup->id,
                'check_in' => $in,
                'check_out' => (clone $in)->addMinutes((int) ($hours[$i] * 60)),
                'hours_worked' => $hours[$i],
                'marked_by' => $admin->id,
            ]);
        }

        // 2. Open event, small desk role (easy to fill, to demo the waitlist)
        $workshop = Event::create([
            'title' => 'Cyber Awareness Workshop',
            'description' => 'Half-day workshop on staying safe online.',
            'venue' => 'Seminar Hall A',
            'event_date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '14:00',
            'status' => EventStatus::Open,
            'min_hours' => 3,
            'created_by' => $admin->id,
        ]);

        $workshopDesk = EventRole::create(['event_id' => $workshop->id, 'name' => 'Registration Desk', 'description' => 'Check guests in', 'slot_limit' => 2]);
        EventRole::create(['event_id' => $workshop->id, 'name' => 'Hospitality', 'description' => 'Refreshments and guest care', 'slot_limit' => 3]);
        EventRole::create(['event_id' => $workshop->id, 'name' => 'Decor', 'description' => 'Stage and hall decoration', 'slot_limit' => 2]);

        foreach ([4, 5] as $i) {
            Signup::create([
                'user_id' => $volunteers[$i]->id,
                'event_role_id' => $workshopDesk->id,
                'status' => SignupStatus::Confirmed,
            ]);
        }

        // 3. Open event that overlaps with event 2 (to demo the overlap check)
        $talk = Event::create([
            'title' => 'Career Talk',
            'description' => 'Industry speakers talk about careers.',
            'venue' => 'Shahnawaz Auditorium',
            'event_date' => now()->addDays(7)->toDateString(),
            'start_time' => '12:00',
            'end_time' => '16:00',
            'status' => EventStatus::Open,
            'min_hours' => 3,
            'created_by' => $admin->id,
        ]);

        EventRole::create(['event_id' => $talk->id, 'name' => 'Stage Management', 'description' => 'Run the stage schedule', 'slot_limit' => 2]);
        EventRole::create(['event_id' => $talk->id, 'name' => 'Photography', 'description' => 'Photos and short clips', 'slot_limit' => 2]);
    }
}