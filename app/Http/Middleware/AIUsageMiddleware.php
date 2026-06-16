<?php

namespace App\Http\Middleware;

use App\Models\AIUsageLog;
use App\Models\SubscriptionPlan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AIUsageMiddleware
{
    // Free tier limits (guests and free-plan users)
    const GUEST_CHAT_LIMIT  = 5;
    const GUEST_STORY_LIMIT = 2;

    public function handle(Request $request, Closure $next, string $type = 'chat')
    {
        $user = Auth::user();
        $ip   = $request->ip();

        if ($user) {
            $subscription = $user->activeSubscription();

            if ($subscription) {
                $plan  = $subscription->plan;
                $limit = $type === 'chat' ? $plan->ai_chat_limit : $plan->ai_story_limit;
                $used  = $user->todayAIUsage($type);
            } else {
                // Free registered user — use free plan limits
                $freePlan = SubscriptionPlan::where('slug', 'free')->first();
                $limit    = $freePlan ? ($type === 'chat' ? $freePlan->ai_chat_limit : $freePlan->ai_story_limit) : self::GUEST_CHAT_LIMIT;
                $used     = $user->todayAIUsage($type);
            }
        } else {
            // Guest user — limit by IP
            $limit = $type === 'chat' ? self::GUEST_CHAT_LIMIT : self::GUEST_STORY_LIMIT;
            $used  = AIUsageLog::where('ip_address', $ip)
                ->where('type', $type)
                ->whereDate('used_at', today())
                ->count();
        }

        if ($used >= $limit) {
            return response()->json([
                'error'   => 'limit_exceeded',
                'message' => "Daily {$type} limit of {$limit} reached. Please subscribe for more access.",
                'limit'   => $limit,
                'used'    => $used,
            ], 429);
        }

        return $next($request);
    }
}
