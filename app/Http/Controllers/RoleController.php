<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $roles = Role::query()
            ->withCount('users')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('roles.index', compact('roles', 'search'));
    }

    public function create(): View
    {
        return view('roles.create', [
            'role' => new Role(),
        ]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        Role::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return to_route('roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role): View
    {
        return view('roles.edit', compact('role'));
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $role->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        return to_route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->users()->exists()) {
            return back()->with('error', 'Role cannot be deleted because it is assigned to users.');
        }

        $role->delete();

        return to_route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
