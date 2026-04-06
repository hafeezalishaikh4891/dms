<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:Admin');
    }

    public function index()
    {
        $users = User::with('department', 'roles')
            ->paginate(15);
        $departments = Department::all();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'departments', 'roles'));
    }

    public function create()
    {
        $departments = Department::all();
        $roles = Role::all();

        return view('admin.users.create', compact('departments', 'roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'department_id' => $request->department_id,
            'is_active' => true,
        ]);

        $user->syncRoles($request->roles);

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->name}' created successfully.");
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        $departments = Department::all();
        $roles = Role::all();
        $userRoles = $user->roles->pluck('id')->toArray();

        return view('admin.users.edit', compact('user', 'departments', 'roles', 'userRoles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->department_id,
            'is_active' => $request->is_active,
        ]);

        // Update password if provided
        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Sync roles by name (roles array contains role names, not IDs)
        $user->syncRoles($request->roles ?? []);

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->name}' updated successfully.");
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        // Prevent deleting the last admin
        if ($user->hasRole('Admin') && User::whereHas('roles', function ($query) {
            $query->where('name', 'Admin');
        })->count() <= 1) {
            return back()->with('error', 'Cannot delete the last Admin user.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$userName}' deleted successfully.");
    }

    public function toggleStatus(User $user)
    {
        $this->authorize('update', $user);

        // Prevent disabling the last admin
        if ($user->hasRole('Admin') && $user->is_active && User::whereHas('roles', function ($query) {
            $query->where('name', 'Admin');
        })->where('is_active', true)->count() <= 1) {
            return back()->with('error', 'Cannot disable the last active Admin user.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User '{$user->name}' has been {$status}.");
    }

    public function resetPassword(User $user, ResetPasswordRequest $request)
    {
        $this->authorize('update', $user);

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', "Password reset successfully for '{$user->name}'.");
    }

    public function showResetForm(User $user)
    {
        $this->authorize('update', $user);

        return view('admin.users.reset-password', compact('user'));
    }
}
