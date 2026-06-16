<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'            => 'Free',
                'slug'            => 'free',
                'price'           => 0,
                'interval'        => 'month',
                'ai_chat_limit'   => 5,
                'ai_story_limit'  => 2,
                'is_active'       => true,
                'features'        => ['5 AI chats/day', '2 stories/day', 'Read all articles'],
            ],
            [
                'name'            => 'Basic',
                'slug'            => 'basic',
                'price'           => 4.99,
                'interval'        => 'month',
                'ai_chat_limit'   => 50,
                'ai_story_limit'  => 10,
                'is_active'       => true,
                'features'        => ['50 AI chats/day', '10 stories/day', 'Priority support'],
            ],
            [
                'name'            => 'Pro',
                'slug'            => 'pro',
                'price'           => 9.99,
                'interval'        => 'month',
                'ai_chat_limit'   => 500,
                'ai_story_limit'  => 50,
                'is_active'       => true,
                'features'        => ['500 AI chats/day', '50 stories/day', 'Advanced analytics', 'API access'],
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::firstOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
