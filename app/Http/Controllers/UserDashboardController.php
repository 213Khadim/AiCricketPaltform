<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user         = Auth::user()->load('subscriptions.plan');
        $subscription = $user->activeSubscription();
        $aiUsageToday = [
            'chat'  => $user->todayAIUsage('chat'),
            'story' => $user->todayAIUsage('story'),
        ];

        return Inertia::render('User/Dashboard', [
            'user'         => $user,
            'subscription' => $subscription,
            'aiUsageToday' => $aiUsageToday,
        ]);
    }

    public function subscription()
    {
        $plans        = SubscriptionPlan::where('is_active', true)->get();
        $user         = Auth::user();
        $subscription = $user->activeSubscription();

        return Inertia::render('User/Subscription', [
            'plans'        => $plans,
            'subscription' => $subscription,
        ]);
    }

    public function transactions()
    {
        $transactions = Auth::user()->transactions()->with('plan')->paginate(10);

        return Inertia::render('User/Transactions', [
            'transactions' => $transactions,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('name', 'phone'));

        return back()->with('success', 'Profile updated!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Incorrect current password.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password updated!');
    }
}
