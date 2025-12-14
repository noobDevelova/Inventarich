<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Display a listing of admin users
     */
    public function index()
    {
        Gate::authorize('manage-admins');

        $admins = User::whereIn('role', ['super_admin', 'admin'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admins.index', compact('admins'));
    }

    /**
     * Show the form for creating a new admin
     */
    public function create()
    {
        Gate::authorize('manage-admins');

        return view('admins.create');
    }

    /**
     * Store a newly created admin
     */
    public function store(Request $request)
    {
        Gate::authorize('manage-admins');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['super_admin', 'admin'])],
        ]);

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // Log activity
        logActivity('created', 'membuat akun admin: ' . $admin->name, $admin);

        return redirect()->route('admins.index')
            ->with('success', 'Admin account created successfully.');
    }

    /**
     * Show the form for editing the admin
     */
    public function edit(User $admin)
    {
        Gate::authorize('manage-admins');

        return view('admins.edit', compact('admin'));
    }

    /**
     * Update the specified admin
     */
    public function update(Request $request, User $admin)
    {
        Gate::authorize('manage-admins');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($admin->id)],
            'role' => ['required', Rule::in(['super_admin', 'admin'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->role = $validated['role'];

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        // Log activity
        logActivity('updated', 'memperbarui akun admin: ' . $admin->name, $admin);

        return redirect()->route('admins.index')
            ->with('success', 'Admin account updated successfully.');
    }

    /**
     * Remove the specified admin
     */
    public function destroy(User $admin)
    {
        Gate::authorize('manage-admins');

        // Prevent deleting yourself
        if ($admin->id === auth()->id()) {
            return redirect()->route('admins.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $adminName = $admin->name;
        $admin->delete();

        // Log activity
        logActivity('deleted', 'menghapus akun admin: ' . $adminName);

        return redirect()->route('admins.index')
            ->with('success', 'Admin account deleted successfully.');
    }
}
