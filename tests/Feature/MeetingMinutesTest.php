<?php

namespace Tests\Feature;

use App\Models\ActionItem;
use App\Models\MeetingMinute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test cases TC01–TC07 from Chapter 6 of the project report,
 * plus authorization and validation checks.
 */
class MeetingMinutesTest extends TestCase
{
    use RefreshDatabase;

    private function validMeeting(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Budget Review',
            'meeting_date' => '2026-11-20',
            'meeting_time' => '10:30',
            'location' => 'Room 204',
            'chairperson' => 'Prof. Sharma',
            'secretary' => 'Hetvi',
            'attendees' => "Alice\nBob",
            'agenda' => '1. Review budget',
            'discussion' => 'Discussed the budget.',
            'decisions' => 'Budget approved.',
            'status' => 'draft',
        ], $overrides);
    }

    public function test_tc01_user_registration(): void
    {
        $this->post('/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', ['email' => 'new@example.com']);
        $this->assertAuthenticated();
    }

    public function test_tc02_login_with_valid_credentials_redirects_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard', absolute: false));

        $this->get('/dashboard')->assertOk()->assertSee('Total meetings');
    }

    public function test_tc03_create_meeting_minutes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/meeting-minutes', $this->validMeeting())
            ->assertRedirect('/meeting-minutes')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('meeting_minutes', [
            'title' => 'Budget Review',
            'user_id' => $user->id,
            'status' => 'draft',
        ]);
    }

    public function test_tc03b_required_fields_are_validated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/meeting-minutes', [])
            ->assertSessionHasErrors(['title', 'meeting_date', 'location', 'chairperson',
                'secretary', 'attendees', 'agenda', 'discussion', 'decisions']);

        $this->assertDatabaseCount('meeting_minutes', 0);
    }

    public function test_tc04_edit_meeting_minutes(): void
    {
        $meeting = MeetingMinute::factory()->draft()->create();

        $this->actingAs($meeting->user)
            ->put("/meeting-minutes/{$meeting->id}", $this->validMeeting(['title' => 'Updated title']))
            ->assertRedirect("/meeting-minutes/{$meeting->id}");

        $this->assertSame('Updated title', $meeting->fresh()->title);
    }

    public function test_tc05_delete_meeting_minutes_and_its_action_items(): void
    {
        $meeting = MeetingMinute::factory()->create();
        ActionItem::factory(2)->for($meeting)->create();

        $this->actingAs($meeting->user)
            ->delete("/meeting-minutes/{$meeting->id}")
            ->assertRedirect('/meeting-minutes');

        $this->assertDatabaseMissing('meeting_minutes', ['id' => $meeting->id]);
        $this->assertDatabaseCount('action_items', 0);
    }

    public function test_tc06_add_action_item(): void
    {
        $meeting = MeetingMinute::factory()->create();

        $this->actingAs($meeting->user)
            ->post("/meeting-minutes/{$meeting->id}/action-items", [
                'task' => 'Prepare report',
                'responsible_person' => 'Bob',
                'deadline' => '2026-12-01',
            ])->assertRedirect("/meeting-minutes/{$meeting->id}");

        $this->assertDatabaseHas('action_items', [
            'meeting_minute_id' => $meeting->id,
            'task' => 'Prepare report',
            'status' => 'pending',
        ]);
    }

    public function test_tc06b_toggle_action_item_status(): void
    {
        $item = ActionItem::factory()->create(['status' => 'pending']);

        $this->actingAs($item->meetingMinute->user)
            ->patch("/action-items/{$item->id}/toggle")
            ->assertRedirect();

        $this->assertSame('completed', $item->fresh()->status);
    }

    public function test_tc07_search_meeting_by_title(): void
    {
        $user = User::factory()->create();
        MeetingMinute::factory()->for($user)->create(['title' => 'Budget Review Q3']);
        MeetingMinute::factory()->for($user)->create(['title' => 'Sports Day Planning', 'location' => 'Ground']);

        $this->actingAs($user)->get('/meeting-minutes?search=Budget')
            ->assertOk()
            ->assertSee('Budget Review Q3')
            ->assertDontSee('Sports Day Planning');
    }

    public function test_filter_by_date_range_and_status(): void
    {
        $user = User::factory()->create();
        MeetingMinute::factory()->for($user)->final()->create(['title' => 'In range final', 'meeting_date' => '2026-10-10']);
        MeetingMinute::factory()->for($user)->draft()->create(['title' => 'In range draft', 'meeting_date' => '2026-10-12']);
        MeetingMinute::factory()->for($user)->final()->create(['title' => 'Out of range', 'meeting_date' => '2026-01-01']);

        $this->actingAs($user)->get('/meeting-minutes?from=2026-10-01&to=2026-10-31&status=final')
            ->assertOk()
            ->assertSee('In range final')
            ->assertDontSee('In range draft')
            ->assertDontSee('Out of range');
    }

    public function test_guests_cannot_access_meetings(): void
    {
        $this->get('/meeting-minutes')->assertRedirect('/login');
        $this->get('/action-items')->assertRedirect('/login');
    }

    public function test_other_users_can_view_but_not_modify(): void
    {
        $meeting = MeetingMinute::factory()->draft()->create();
        $item = ActionItem::factory()->for($meeting)->create();
        $other = User::factory()->create();

        $this->actingAs($other)->get("/meeting-minutes/{$meeting->id}")->assertOk()->assertSee($meeting->title);
        $this->actingAs($other)->get("/meeting-minutes/{$meeting->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/meeting-minutes/{$meeting->id}", $this->validMeeting())->assertForbidden();
        $this->actingAs($other)->delete("/meeting-minutes/{$meeting->id}")->assertForbidden();
        $this->actingAs($other)->post("/meeting-minutes/{$meeting->id}/action-items", [
            'task' => 'x', 'responsible_person' => 'y', 'deadline' => '2026-12-01',
        ])->assertForbidden();
        $this->actingAs($other)->patch("/action-items/{$item->id}/toggle")->assertForbidden();
    }

    public function test_final_minutes_are_locked_but_action_items_still_trackable(): void
    {
        $meeting = MeetingMinute::factory()->final()->create();
        $item = ActionItem::factory()->for($meeting)->create(['status' => 'pending']);

        $this->actingAs($meeting->user)->get("/meeting-minutes/{$meeting->id}/edit")->assertForbidden();
        $this->actingAs($meeting->user)->patch("/action-items/{$item->id}/toggle")->assertRedirect();
        $this->assertSame('completed', $item->fresh()->status);
    }

    public function test_action_items_page_filters_overdue(): void
    {
        $user = User::factory()->create();
        $meeting = MeetingMinute::factory()->for($user)->create();
        ActionItem::factory()->for($meeting)->create(['task' => 'Late task', 'status' => 'pending', 'deadline' => now()->subDays(3)]);
        ActionItem::factory()->for($meeting)->create(['task' => 'Future task', 'status' => 'pending', 'deadline' => now()->addDays(3)]);

        $this->actingAs($user)->get('/action-items?status=overdue')
            ->assertOk()
            ->assertSee('Late task')
            ->assertDontSee('Future task');
    }
}
