<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * List all registered users and admins with role filtering.
     */
    public function index(Request $request): View
    {
        $query = User::withCount('orders')->latest();

        if ($request->filled('role') && in_array($request->query('role'), [User::ROLE_ADMIN, User::ROLE_USER], true)) {
            $query->where('role', $request->query('role'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        $metrics = [
            'total_accounts' => User::count(),
            'admin_count' => User::where('role', User::ROLE_ADMIN)->count(),
            'user_count' => User::where('role', User::ROLE_USER)->count(),
        ];

        return view('admin.users.index', compact('users', 'metrics'));
    }

    /**
     * Switch a user's account type between Admin and User.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:' . User::ROLE_ADMIN . ',' . User::ROLE_USER,
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== User::ROLE_ADMIN) {
            return back()->with('error', 'You cannot remove your own administrator privileges.');
        }

        $user->role = $validated['role'];
        $user->save();

        return back()->with('success', "{$user->name}'s account type updated to {$user->roleLabel()}.");
    }
}
