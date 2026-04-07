<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResolvesRestaurant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    use ResolvesRestaurant;

    public function index()
    {
        $restaurant = $this->currentRestaurant();

        $staff = $restaurant->staff()->with('roles', 'permissions')->get()->map(fn ($user) => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
            'is_blocked' => $user->is_blocked,
        ]);

        return Inertia::render('Staff/Index', [
            'staff' => $staff,
        ]);
    }

    public function create()
    {
        $roles = Role::where(function ($q) {
            $q->whereNull('restaurant_id')
                ->orWhere('restaurant_id', $this->currentRestaurant()->id);
        })->where('name', '!=', 'super_admin')
            ->where('name', '!=', 'restaurant_owner')
            ->with('permissions')
            ->get()
            ->map(fn ($role) => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name'),
            ]);

        return Inertia::render('Staff/Create', [
            'roles' => $roles,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'restaurant_id' => $this->currentRestaurant()->id,
            'email_verified_at' => now(),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('staff.index')
            ->with('success', 'Pracownik został dodany.');
    }

    public function edit(User $user)
    {
        $restaurant = $this->currentRestaurant();

        if ($user->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        $roles = Role::where(function ($q) use ($restaurant) {
            $q->whereNull('restaurant_id')
                ->orWhere('restaurant_id', $restaurant->id);
        })->where('name', '!=', 'super_admin')
            ->where('name', '!=', 'restaurant_owner')
            ->with('permissions')
            ->get()
            ->map(fn ($role) => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name'),
            ]);

        return Inertia::render('Staff/Edit', [
            'staffUser' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getRoleNames()->first(),
                'denied_permissions' => $user->deniedPermissions(),
            ],
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $user)
    {
        if ($user->restaurant_id !== $this->currentRestaurant()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'role' => 'required|exists:roles,name',
            'denied_permissions' => 'array',
            'denied_permissions.*' => 'string',
        ]);

        $user->syncRoles([$validated['role']]);

        // Zapisz overrides
        $user->permissionOverrides()->delete();
        foreach ($validated['denied_permissions'] ?? [] as $perm) {
            $user->permissionOverrides()->create([
                'permission' => $perm,
                'denied' => true,
            ]);
        }

        return redirect()->route('staff.index')
            ->with('success', 'Uprawnienia pracownika zaktualizowane.');
    }

    public function destroy(User $user)
    {
        if ($user->restaurant_id !== $this->currentRestaurant()->id) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Pracownik został usunięty.');
    }
}
