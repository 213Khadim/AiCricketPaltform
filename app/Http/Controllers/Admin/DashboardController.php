<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIUsageLog;
use App\Models\Post;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'       => User::count(),
            'posts'       => Post::count(),
            'ai_requests' => AIUsageLog::count(),
            'revenue'     => Transaction::where('status', 'completed')->sum('amount'),
        ];

        $weeklyTraffic = Post::selectRaw('DAYOFWEEK(created_at) as day, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('day')
            ->pluck('count', 'day')
            ->toArray();

        $recentPosts = Post::with('category')->latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();

        $aiLogs = AIUsageLog::with('user')
            ->latest()
            ->take(10)
            ->get()
            ->map(fn($log) => [
                'id'    => $log->id,
                'user'  => $log->user?->name ?? 'Guest',
                'type'  => $log->type,
                'query' => $log->query,
                'time'  => $log->used_at->diffForHumans(),
            ]);

        return Inertia::render('Admin/Dashboard', [
            'stats'         => $stats,
            'weeklyTraffic' => array_values($weeklyTraffic),
            'recentPosts'   => $recentPosts,
            'recentUsers'   => $recentUsers,
            'aiLogs'        => $aiLogs,
        ]);
    }
}
