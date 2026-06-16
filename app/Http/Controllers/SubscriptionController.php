<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id'        => 'required|exists:subscription_plans,id',
            'payment_method' => 'required|string',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $user = Auth::user();

        // Cancel any existing active subscription
        $user->subscriptions()
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        // Create transaction (in real app: integrate payment gateway)
        $transaction = Transaction::create([
            'user_id'              => $user->id,
            'subscription_plan_id' => $plan->id,
            'transaction_id'       => 'TXN-' . strtoupper(Str::random(12)),
            'amount'               => $plan->price,
            'currency'             => 'USD',
            'status'               => 'completed',
            'payment_method'       => $request->payment_method,
            'meta'                 => ['plan_name' => $plan->name],
        ]);

        // Activate subscription
        $expiresAt = $plan->interval === 'year' ? now()->addYear() : now()->addMonth();

        Subscription::create([
            'user_id'              => $user->id,
            'subscription_plan_id' => $plan->id,
            'status'               => 'active',
            'starts_at'            => now(),
            'expires_at'           => $expiresAt,
        ]);

        return back()->with('success', "Subscribed to {$plan->name} plan successfully!");
    }

    public function cancel()
    {
        Auth::user()
            ->subscriptions()
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        return back()->with('success', 'Subscription cancelled.');
    }
}
