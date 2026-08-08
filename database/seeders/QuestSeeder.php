<?php

namespace Database\Seeders;

use App\Models\Quest;
use Illuminate\Database\Seeder;

class QuestSeeder extends Seeder
{
    public function run(): void
    {
        Quest::query()->delete();

        Quest::create([
            'title' => 'Save Today',
            'description' => 'Save Rp20.000 for your wedding fund today.',
            'type' => 'daily',
            'target_amount' => 20000,
            'xp_reward' => 20,
            'is_active' => true,
        ]);

        Quest::create([
            'title' => 'Wedding Talk',
            'description' => 'Discuss your wedding plans with your partner.',
            'type' => 'daily',
            'target_amount' => null,
            'xp_reward' => 10,
            'is_active' => true,
        ]);

        Quest::create([
            'title' => 'Wedding Inspiration',
            'description' => 'Save one wedding inspiration for your journey.',
            'type' => 'daily',
            'target_amount' => null,
            'xp_reward' => 15,
            'is_active' => true,
        ]);

        Quest::create([
            'title' => 'Weekly Saver',
            'description' => 'Save Rp500.000 together this week.',
            'type' => 'weekly',
            'target_amount' => 500000,
            'xp_reward' => 100,
            'is_active' => true,
        ]);

        Quest::create([
            'title' => 'Wedding Planning',
            'description' => 'Complete one wedding planning activity together.',
            'type' => 'couple',
            'target_amount' => null,
            'xp_reward' => 25,
            'is_active' => true,
        ]);

        Quest::create([
            'title' => 'First Saving',
            'description' => 'Make your first wedding fund saving.',
            'type' => 'achievement',
            'target_amount' => null,
            'xp_reward' => 50,
            'is_active' => true,
        ]);
    }
}
