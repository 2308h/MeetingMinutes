<?php

namespace Database\Factories;

use App\Models\MeetingMinute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ActionItem>
 */
class ActionItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'meeting_minute_id' => MeetingMinute::factory(),
            'task' => fake()->randomElement([
                'Prepare budget report for next quarter', 'Book seminar hall for guest lecture',
                'Circulate minutes to all attendees', 'Collect feedback forms from students',
                'Update project timeline in shared sheet', 'Contact vendor for sound system quote',
                'Draft notice for upcoming exam schedule', 'Review placement drive registrations',
                'Send reminder email about submission deadline', 'Finalise sponsor list for annual fest',
                'Set up projector and test video link', 'Compile attendance summary for the month',
            ]),
            'responsible_person' => fake()->name(),
            'deadline' => fake()->dateTimeBetween('-2 weeks', '+1 month'),
            'status' => fake()->randomElement(['pending', 'pending', 'completed']),
        ];
    }
}
