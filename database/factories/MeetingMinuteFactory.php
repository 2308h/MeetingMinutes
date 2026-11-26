<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\MeetingMinute>
 */
class MeetingMinuteFactory extends Factory
{
    public function definition(): array
    {
        $topics = ['Weekly Sync', 'Budget Review', 'Project Kickoff', 'Sprint Planning', 'Department Meeting',
            'Exam Committee', 'Annual Fest Planning', 'Placement Cell Review', 'Faculty Board', 'Client Review'];

        return [
            'user_id' => User::factory(),
            'title' => fake()->randomElement($topics).' – '.fake()->monthName(),
            'meeting_date' => fake()->dateTimeBetween('-3 months', '+2 weeks'),
            'meeting_time' => fake()->randomElement([null, '09:30:00', '11:00:00', '14:00:00', '16:30:00']),
            'location' => fake()->randomElement(['Conference Room A', 'Room 204', 'Seminar Hall', 'https://meet.google.com/abc-defg-hij', 'Principal Office']),
            'chairperson' => fake()->name(),
            'secretary' => fake()->name(),
            'attendees' => collect(range(1, fake()->numberBetween(3, 7)))->map(fn () => fake()->name())->implode("\n"),
            'agenda' => "1. Review of previous minutes\n2. Progress update from each team\n3. Budget and resources\n4. Any other business",
            'discussion' => "The previous minutes were read and approved.\n\nEach team lead shared progress. Most tasks are on track; two items were delayed due to pending approvals.\n\nMembers discussed budget allocation and agreed that spending must be reported before the next meeting.",
            'decisions' => "- Previous minutes approved without changes.\n- Delayed items to be escalated to the HOD.\n- Next meeting to be held in two weeks.",
            'status' => fake()->randomElement(['draft', 'final']),
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => 'draft']);
    }

    public function final(): static
    {
        return $this->state(['status' => 'final']);
    }
}
