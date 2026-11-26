<?php

namespace Database\Seeders;

use App\Models\ActionItem;
use App\Models\MeetingMinute;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data for presentations. Login: demo@example.com / password
     */
    public function run(): void
    {
        $demo = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
        ]);

        $colleague = User::factory()->create([
            'name' => 'Colleague User',
            'email' => 'colleague@example.com',
        ]);


        MeetingMinute::factory(8)->for($demo)->create()->each(
            fn ($m) => ActionItem::factory(fake()->numberBetween(1, 4))->for($m)->create()
        );
        MeetingMinute::factory(4)->for($colleague)->create()->each(
            fn ($m) => ActionItem::factory(fake()->numberBetween(0, 3))->for($m)->create()
        );
    }
}
