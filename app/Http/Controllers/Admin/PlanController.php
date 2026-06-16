<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlanController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::withCount('subscriptions')->get();
        return Inertia::render('Admin/Plans/Index', ['plans' => $plans]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:100',
            'slug'            => 'required|string|unique:subscription_plans,slug',
            'price'           => 'required|numeric|min:0',
            'interval'        => 'required|in:month,year',
            'ai_chat_limit'   => 'required|integer|min:0',
            'ai_story_limit'  => 'required|integer|min:0',
            'features'        => 'nullable|array',
        ]);

        SubscriptionPlan::create($data);
        return back()->with('success', 'Plan created!');
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'price'          => 'required|numeric|min:0',
            'interval'       => 'required|in:month,year',
            'ai_chat_limit'  => 'required|integer|min:0',
            'ai_story_limit' => 'required|integer|min:0',
            'is_active'      => 'boolean',
            'features'       => 'nullable|array',
        ]);

        $plan->update($data);
        return back()->with('success', 'Plan updated!');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        $plan->delete();
        return back()->with('success', 'Plan deleted.');
    }
}
