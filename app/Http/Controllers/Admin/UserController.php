<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $users = User::query()
            ->when(
                $search !== '',
                fn ($q) => $q->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%"),
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // Article counts per user — gracefully absent when Blog plugin is inactive.
        $articleCounts = collect();

        if (Schema::hasTable('articles')) {
            $articleCounts = DB::table('articles')
                ->select('author_id', DB::raw('count(*) as total'))
                ->groupBy('author_id')
                ->pluck('total', 'author_id');
        }

        return view('admin.users.index', compact('users', 'search', 'articleCounts'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => $data['password'],
            'role'              => $data['role'],
            'membership_status' => $data['membership_status'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$data['name']}' created.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        // Prevent admin from demoting themselves.
        if ($user->id === $request->user()->id && $request->input('role') !== $user->role->value) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $data = $request->validated();

        $user->name              = $data['name'];
        $user->email             = $data['email'];
        $user->role              = $data['role'];
        $user->membership_status = $data['membership_status'];

        // Only update password when one was explicitly supplied.
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->name}' updated.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted.');
    }
}
