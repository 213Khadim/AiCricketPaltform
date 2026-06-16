<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $posts = [
            [
                'category_slug' => 'international',
                'title'         => 'Virat Kohli Smashes Record 50th Test Century in Historic Innings',
                'emoji'         => '🏏',
                'excerpt'       => 'In a breathtaking display of batting mastery, Virat Kohli has etched his name further into cricket history by scoring his 50th Test century against Australia at the MCG.',
                'status'        => 'published',
                'is_featured'   => true,
                'views'         => 24500,
                'read_time'     => '4 min',
            ],
            [
                'category_slug' => 'ipl',
                'title'         => 'IPL 2025 Final: Mumbai Indians vs. Chennai Super Kings — Preview & Prediction',
                'emoji'         => '🏆',
                'excerpt'       => 'The two titans of Indian Premier League cricket clash once again. Our AI analysis gives MI a 58% chance of victory based on current form and head-to-head records.',
                'status'        => 'published',
                'is_featured'   => false,
                'views'         => 41200,
                'read_time'     => '6 min',
            ],
            [
                'category_slug' => 'psl',
                'title'         => 'Babar Azam Retains #1 ODI Ranking After Brilliant Series Against England',
                'emoji'         => '⭐',
                'excerpt'       => 'Pakistan captain Babar Azam consolidated his position as the world\'s top-ranked ODI batter with a match-winning century in the deciding game against England.',
                'status'        => 'published',
                'is_featured'   => false,
                'views'         => 18700,
                'read_time'     => '3 min',
            ],
            [
                'category_slug' => 'analysis',
                'title'         => 'AI Predicts Top 5 Breakout Players of the 2025-26 Cricket Season',
                'emoji'         => '🤖',
                'excerpt'       => 'Our machine learning model has analyzed thousands of data points to identify the young players most likely to have a transformational 2025-26 season.',
                'status'        => 'published',
                'is_featured'   => false,
                'views'         => 32100,
                'read_time'     => '5 min',
            ],
            [
                'category_slug' => 'psl',
                'title'         => 'PSL Season 10: Complete Schedule, Teams & What to Expect',
                'emoji'         => '🌙',
                'excerpt'       => 'Pakistan Super League returns with a bang in its 10th season. Here\'s everything you need to know about the teams, schedule, and key matchups to watch.',
                'status'        => 'published',
                'is_featured'   => false,
                'views'         => 15400,
                'read_time'     => '7 min',
            ],
            [
                'category_slug' => 'analysis',
                'title'         => 'The Science of Swing Bowling: How Modern Pitches Affect Ball Movement',
                'emoji'         => '🌀',
                'excerpt'       => 'A deep dive into the aerodynamics of swing bowling and how the Dukes, Kookaburra, and SG balls behave differently across Test-playing nations.',
                'status'        => 'draft',
                'is_featured'   => false,
                'views'         => 9800,
                'read_time'     => '8 min',
            ],
        ];

        foreach ($posts as $post) {
            $catId = $categories[$post['category_slug']] ?? null;
            Post::firstOrCreate(['slug' => Str::slug($post['title'])], [
                'category_id' => $catId,
                'title'       => $post['title'],
                'slug'        => Str::slug($post['title']),
                'excerpt'     => $post['excerpt'],
                'emoji'       => $post['emoji'],
                'status'      => $post['status'],
                'is_featured' => $post['is_featured'],
                'views'       => $post['views'],
                'read_time'   => $post['read_time'],
            ]);
        }
    }
}
