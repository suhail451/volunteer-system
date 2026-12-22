<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\SignupStatus;
use App\Models\Signup;
use App\Services\SignupService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsTestData;
use Tests\TestCase;

class SignupRulesTest extends TestCase
{
    use RefreshDatabase, BuildsTestData;

    private function service(): SignupService
    {
        return app(SignupService::class);
    }

    public function test_volunteer_is_confirmed_when_a_slot_is_free(): void
    {
        $role = $this->makeRole($this->makeEvent(), 2);

        $signup = $this->service()->join($this->makeUser(), $role);

        $this->assertSame(SignupStatus::Confirmed, $signup->status);
    }

    public function test_volunteer_goes_to_the_waitlist_when_the_role_is_full(): void
    {
        $role = $this->makeRole($this->makeEvent(), 1);
        $this->service()->join($this->makeUser(), $role);

        $signup = $this->service()->join($this->makeUser(), $role);

        $this->assertSame(SignupStatus::Waitlisted, $signup->status);
        $this->assertNotNull($signup->waitlisted_at);
    }

    public function test_a_role_is_never_overbooked(): void
    {
        $role = $this->makeRole($this->makeEvent(), 2);

        for ($i = 0; $i < 5; $i++) {
            $this->service()->join($this->makeUser(), $role);
        }

        $confirmed = Signup::where('event_role_id', $role->id)->where('status', 'confirmed')->count();
        $waitlisted = Signup::where('event_role_id', $role->id)->where('status', 'waitlisted')->count();

        $this->assertSame(2, $confirmed);
        $this->assertSame(3, $waitlisted);
    }

    public function test_duplicate_signup_for_the_same_role_is_refused(): void
    {
        $role = $this->makeRole($this->makeEvent(), 2);
        $volunteer = $this->makeUser();
        $this->service()->join($volunteer, $role);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('already signed up');

        $this->service()->join($volunteer, $role);
    }

    public function test_overlapping_events_are_refused(): void
    {
        $date = now()->addDays(7)->toDateString();
        $morning = $this->makeEvent(['title' => 'Morning Event', 'event_date' => $date, 'start_time' => '10:00', 'end_time' => '14:00']);
        $clashing = $this->makeEvent(['title' => 'Clashing Event', 'event_date' => $date, 'start_time' => '12:00', 'end_time' => '16:00']);
        $volunteer = $this->makeUser();

        $this->service()->join($volunteer, $this->makeRole($morning));

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Morning Event');

        $this->service()->join($volunteer, $this->makeRole($clashing));
    }

    public function test_events_that_only_touch_at_the_edge_are_allowed(): void
    {
        $date = now()->addDays(7)->toDateString();
        $first = $this->makeEvent(['event_date' => $date, 'start_time' => '09:00', 'end_time' => '11:00']);
        $second = $this->makeEvent(['event_date' => $date, 'start_time' => '11:00', 'end_time' => '13:00']);
        $volunteer = $this->makeUser();

        $this->service()->join($volunteer, $this->makeRole($first));
        $signup = $this->service()->join($volunteer, $this->makeRole($second));

        $this->assertSame(SignupStatus::Confirmed, $signup->status);
    }

    public function test_signup_is_refused_when_the_event_is_not_open(): void
    {
        $role = $this->makeRole($this->makeEvent(['status' => EventStatus::Closed]), 2);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('not open');

        $this->service()->join($this->makeUser(), $role);
    }

    public function test_cancelling_a_confirmed_signup_promotes_the_first_person_on_the_waitlist(): void
    {
        $role = $this->makeRole($this->makeEvent(), 1);

        $confirmed = $this->service()->join($this->makeUser(), $role);
        $secondInLine = $this->service()->join($this->makeUser(), $role);
        $thirdInLine = $this->service()->join($this->makeUser(), $role);

        $this->service()->cancel($confirmed);

        $this->assertSame(SignupStatus::Cancelled, $confirmed->fresh()->status);
        $this->assertSame(SignupStatus::Confirmed, $secondInLine->fresh()->status);
        $this->assertSame(SignupStatus::Waitlisted, $thirdInLine->fresh()->status);
    }

    public function test_cancelling_a_waitlisted_signup_does_not_promote_anyone(): void
    {
        $role = $this->makeRole($this->makeEvent(), 1);

        $confirmed = $this->service()->join($this->makeUser(), $role);
        $secondInLine = $this->service()->join($this->makeUser(), $role);
        $thirdInLine = $this->service()->join($this->makeUser(), $role);

        $this->service()->cancel($secondInLine);

        $this->assertSame(SignupStatus::Confirmed, $confirmed->fresh()->status);
        $this->assertSame(SignupStatus::Cancelled, $secondInLine->fresh()->status);
        $this->assertSame(SignupStatus::Waitlisted, $thirdInLine->fresh()->status);
    }

    public function test_a_cancelled_volunteer_can_join_again_without_a_second_row(): void
    {
        $role = $this->makeRole($this->makeEvent(), 2);
        $volunteer = $this->makeUser();

        $signup = $this->service()->join($volunteer, $role);
        $this->service()->cancel($signup);
        $again = $this->service()->join($volunteer, $role);

        $this->assertSame(SignupStatus::Confirmed, $again->status);
        $this->assertSame(1, Signup::where('user_id', $volunteer->id)->where('event_role_id', $role->id)->count());
    }
}