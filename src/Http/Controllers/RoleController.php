<?php

namespace Melbedran\RolePermession\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Melbedran\RolePermession\Models\Role;
use Melbedran\RolePermession\Support\AbilityManager;

class RoleController extends Controller
{
    public function index(AbilityManager $abilities): View
    {
        Gate::authorize('roles.view');

        $roles = Role::query()
            ->withCount('abilities')
            ->orderBy('name')
            ->get();

        return view('role-permession::roles.index', [
            'roles' => $roles,
            'catalog' => $abilities->translatedCatalog(),
        ]);
    }

    public function create(AbilityManager $abilities): View
    {
        Gate::authorize('roles.create');

        return view('role-permession::roles.create', [
            'catalog' => $abilities->translatedCatalog(),
            'grouped' => $abilities->groupedCatalog(),
            'selected' => [],
        ]);
    }

    public function store(Request $request, AbilityManager $abilities): RedirectResponse
    {
        Gate::authorize('roles.create');

        $data = $this->validated($request, $abilities);

        Role::createWithAbilities($data);

        return redirect()
            ->route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.index')
            ->with('role_permession_success', __('role-permession::messages.roles.created'));
    }

    public function edit(Role $role, AbilityManager $abilities): View
    {
        Gate::authorize('roles.update');

        $role->load('abilities');

        $selected = $role->abilities
            ->pluck('type', 'ability')
            ->all();

        return view('role-permession::roles.edit', [
            'role' => $role,
            'catalog' => $abilities->translatedCatalog(),
            'grouped' => $abilities->groupedCatalog(),
            'selected' => $selected,
        ]);
    }

    public function update(Request $request, Role $role, AbilityManager $abilities): RedirectResponse
    {
        Gate::authorize('roles.update');

        $data = $this->validated($request, $abilities);

        $role->updateWithAbilities($data);

        return redirect()
            ->route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.index')
            ->with('role_permession_success', __('role-permession::messages.roles.updated'));
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('roles.delete');

        $role->abilities()->delete();
        $role->delete();

        return redirect()
            ->route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.index')
            ->with('role_permession_success', __('role-permession::messages.roles.deleted'));
    }

    /**
     * @return array{name: string, abilities: array<string, string>}
     */
    protected function validated(Request $request, AbilityManager $abilities): array
    {
        $catalog = $abilities->codes();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'abilities' => ['nullable', 'array'],
            'abilities.*' => ['in:allow,deny,inherit'],
        ]);

        $resolvedAbilities = [];
        foreach ($catalog as $code) {
            $resolvedAbilities[$code] = $data['abilities'][$code] ?? 'inherit';
        }

        return [
            'name' => $data['name'],
            'abilities' => $resolvedAbilities,
        ];
    }
}
