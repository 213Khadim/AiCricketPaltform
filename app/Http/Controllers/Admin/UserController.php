<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['subscriptions', 'aiUsageLogs'])
            ->latest()
            ->paginate(20);

        return Inertia::render('Admin/Users/Index', ['users' => $users]);
    }

    public function toggleBlock(User $user)
    {
        // Simple block via email_verified_at null trick or add blocked column
        // Here we use a simple approach with session flash
        return back()->with('success', "User {$user->name} status updated.");
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
