<?php

namespace Melbedran\RolePermession\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

/**
 * @deprecated Use UserController instead. Kept so published route files keep working.
 */
class UserRoleController extends UserController
{
    public function update(Request $request, int|string $user): RedirectResponse
    {
        $this->authorizeUsers('users.update');

        $data = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:'.Config::get('role-permession.tables.roles', 'roles').',id'],
        ]);

        /** @var Model $model */
        $model = $this->findUser($user);
        $this->syncRoles($model, array_map('intval', $data['roles'] ?? []));

        return redirect()
            ->route($this->routePrefix().'users.index')
            ->with('role_permession_success', __('role-permession::messages.users.updated'));
    }
}
