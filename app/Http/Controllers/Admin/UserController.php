<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles', 'restaurant', 'worksAtRestaurant');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $request->role));
        }

        return Inertia::render('Admin/Users/Index', [
            'users' => $query->orderByDesc('created_at')->paginate(25)->withQueryString(),
            'filters' => $request->only('search', 'role'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Users/Create', [
            'roles' => Role::with('permissions')->get()->map(fn ($r) => [
                'name' => $r->name,
                'permissions' => $r->permissions->pluck('name'),
            ]),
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
            'email_verified_at' => now(),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('admin.users.index')
            ->with('success', 'Użytkownik został utworzony.');
    }

    public function show(User $user)
    {
        $user->load('roles', 'restaurant.subscription.plan', 'worksAtRestaurant');

        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
        ]);
    }

    public function edit(User $user)
    {
        $user->load('roles', 'permissions');

        return Inertia::render('Admin/Users/Edit', [
            'editUser' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
                'denied_permissions' => $user->deniedPermissions(),
            ],
            'allRoles' => Role::with('permissions')->get()->map(fn ($r) => [
                'name' => $r->name,
                'permissions' => $r->permissions->pluck('name'),
            ]),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
            'denied_permissions' => 'array',
            'denied_permissions.*' => 'string',
        ]);

        $user->syncRoles($validated['roles'] ?? []);
        $user->syncPermissions([]);

        // Zapisz overrides
        $user->permissionOverrides()->delete();
        foreach ($validated['denied_permissions'] ?? [] as $perm) {
            $user->permissionOverrides()->create([
                'permission' => $perm,
                'denied' => true,
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Uprawnienia użytkownika zaktualizowane.');
    }

    public function toggleBlock(User $user)
    {
        $user->update(['is_blocked' => !$user->is_blocked]);

        return back()->with('success', $user->is_blocked ? 'Użytkownik zablokowany.' : 'Użytkownik odblokowany.');
    }

    private function groupedPermissions(): array
    {
        $permissions = Permission::orderBy('name')->pluck('name');

        $grouped = [];
        foreach ($permissions as $perm) {
            [$group] = explode('.', $perm);
            $grouped[$group][] = $perm;
        }

        return $grouped;
    }
}
