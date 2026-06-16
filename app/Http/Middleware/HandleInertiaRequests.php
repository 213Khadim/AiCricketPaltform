<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user         = $request->user();
        $admin        = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        $subscription = null;

        if ($user) {
            $subscription = $user->activeSubscription();
        }

        return [
            ...parent::share($request),
            'admin' => $admin ? ['id' => $admin->id, 'name' => $admin->name, 'role' => $admin->role] : null,
            'auth' => [
                'user' => $user ? [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'subscription' => $subscription ? [
                        'plan'       => $subscription->plan->name ?? 'Free',
                        'expires_at' => $subscription->expires_at,
                    ] : null,
                ] : null,
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error'   => $request->session()->get('error'),
            ],
        ];
    }
}
