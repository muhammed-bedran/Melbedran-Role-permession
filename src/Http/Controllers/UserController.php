<?php

namespace Melbedran\RolePermession\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Melbedran\RolePermession\Models\Role;
use Melbedran\RolePermession\Support\AbilityManager;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeUsers('users.view');

        $userModel = $this->userModel();
        $nameColumn = $this->field('name');
        $emailColumn = $this->field('email');

        $users = $userModel::query()
            ->when(
                $request->filled('q'),
                function ($query) use ($request, $nameColumn, $emailColumn) {
                    $q = '%'.$request->string('q').'%';
                    $query->where(function ($inner) use ($q, $nameColumn, $emailColumn) {
                        $inner->where($nameColumn, 'like', $q)
                            ->orWhere($emailColumn, 'like', $q);
                    });
                }
            )
            ->with('roles')
            ->orderBy($nameColumn)
            ->paginate(15)
            ->withQueryString();

        return view('role-permession::users.index', [
            'users' => $users,
            'q' => $request->string('q')->toString(),
            'nameColumn' => $nameColumn,
            'emailColumn' => $emailColumn,
            'canCreate' => $this->allowsUsers('users.create'),
            'canUpdate' => $this->allowsUsers('users.update'),
            'canDelete' => $this->allowsUsers('users.delete'),
        ]);
    }

    public function create(): View
    {
        $this->authorizeUsers('users.create');

        return view('role-permession::users.create', [
            'user' => null,
            'roles' => Role::query()->orderBy('name')->get(),
            'selectedRoles' => [],
            'showSuperAdmin' => $this->canManageSuperAdmin(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeUsers('users.create');

        $data = $this->validated($request);
        $userModel = $this->userModel();

        /** @var Model $user */
        $user = new $userModel;
        $this->fillUser($user, $data, true);
        $user->save();
        $this->syncRoles($user, $data['roles'] ?? []);

        return redirect()
            ->route($this->routePrefix().'users.index')
            ->with('role_permession_success', __('role-permession::messages.users.created'));
    }

    public function edit(int|string $user): View
    {
        $this->authorizeUsers('users.update');

        $model = $this->findUser($user);
        $model->load('roles');

        return view('role-permession::users.edit', [
            'user' => $model,
            'roles' => Role::query()->orderBy('name')->get(),
            'selectedRoles' => $model->roles->pluck('id')->all(),
            'showSuperAdmin' => $this->canManageSuperAdmin(),
        ]);
    }

    public function update(Request $request, int|string $user): RedirectResponse
    {
        $this->authorizeUsers('users.update');

        $model = $this->findUser($user);
        $data = $this->validated($request, $model);

        $this->fillUser($model, $data, false);
        $model->save();
        $this->syncRoles($model, $data['roles'] ?? []);

        return redirect()
            ->route($this->routePrefix().'users.index')
            ->with('role_permession_success', __('role-permession::messages.users.updated'));
    }

    public function destroy(int|string $user): RedirectResponse
    {
        $this->authorizeUsers('users.delete');

        $model = $this->findUser($user);

        if (auth()->id() !== null && (string) auth()->id() === (string) $model->getKey()) {
            return redirect()
                ->route($this->routePrefix().'users.index')
                ->withErrors(['user' => __('role-permession::messages.users.cannot_delete_self')]);
        }

        if (method_exists($model, 'roles')) {
            $model->roles()->detach();
        }

        $model->delete();

        return redirect()
            ->route($this->routePrefix().'users.index')
            ->with('role_permession_success', __('role-permession::messages.users.deleted'));
    }

    /**
     * @return array{name: string, email: string, password: ?string, roles: list<int>, super_admin?: bool}
     */
    protected function validated(Request $request, ?Model $user = null): array
    {
        $userModel = $this->userModel();
        $table = (new $userModel)->getTable();
        $emailColumn = $this->field('email');
        $isCreate = $user === null;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique($table, $emailColumn)->ignore($user?->getKey()),
            ],
            'password' => [$isCreate ? 'required' : 'nullable', 'confirmed', Password::min(8)],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:'.Config::get('role-permession.tables.roles', 'roles').',id'],
        ];

        if ($this->canManageSuperAdmin()) {
            $rules['super_admin'] = ['nullable', 'boolean'];
        }

        $data = $request->validate($rules);
        $data['roles'] = array_map('intval', $data['roles'] ?? []);
        $data['password'] = $data['password'] ?? null;

        if ($this->canManageSuperAdmin()) {
            $data['super_admin'] = $request->boolean('super_admin');
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function fillUser(Model $user, array $data, bool $isCreate): void
    {
        $user->setAttribute($this->field('name'), $data['name']);
        $user->setAttribute($this->field('email'), $data['email']);

        if ($isCreate || filled($data['password'] ?? null)) {
            $user->setAttribute($this->field('password'), $this->passwordValue($user, (string) $data['password']));
        }

        $superAdminColumn = Config::get('role-permession.super_admin_column');
        if ($superAdminColumn && $this->canManageSuperAdmin() && array_key_exists('super_admin', $data)) {
            $user->setAttribute($superAdminColumn, (bool) $data['super_admin']);
        }
    }

    protected function passwordValue(Model $user, string $password): string
    {
        $casts = $user->getCasts();
        $column = $this->field('password');

        if (($casts[$column] ?? null) === 'hashed') {
            return $password;
        }

        return Hash::make($password);
    }

    /**
     * @param  list<int>  $roleIds
     */
    protected function syncRoles(Model $user, array $roleIds): void
    {
        if (! method_exists($user, 'roles')) {
            abort(422, __('role-permession::messages.users.missing_trait'));
        }

        $user->roles()->sync($roleIds);
    }

    protected function findUser(int|string $user): Model
    {
        return $this->userModel()::query()->findOrFail($user);
    }

    protected function authorizeUsers(string $ability): void
    {
        if (! $this->allowsUsers($ability)) {
            abort(403);
        }
    }

    protected function allowsUsers(string $ability): bool
    {
        $manager = app(AbilityManager::class);
        $user = auth()->user();

        if ($manager->userAllows($user, $ability)) {
            return true;
        }

        $fallback = match ($ability) {
            'users.view' => ['roles.view', 'roles.update'],
            'users.create', 'users.update' => ['roles.update'],
            'users.delete' => ['roles.delete', 'roles.update'],
            default => [],
        };

        foreach ($fallback as $code) {
            if ($manager->userAllows($user, $code)) {
                return true;
            }
        }

        return false;
    }

    protected function canManageSuperAdmin(): bool
    {
        $column = Config::get('role-permession.super_admin_column');
        if (! $column) {
            return false;
        }

        $table = (new ($this->userModel()))->getTable();
        if (! Schema::hasColumn($table, $column)) {
            return false;
        }

        $user = auth()->user();

        return $user && (bool) data_get($user, $column);
    }

    protected function field(string $key): string
    {
        return (string) Config::get('role-permession.user_fields.'.$key, $key);
    }

    protected function routePrefix(): string
    {
        return (string) config('role-permession.ui.route_name_prefix', 'role-permession.');
    }

    /** @return class-string<Model> */
    protected function userModel(): string
    {
        return Config::get('auth.providers.users.model');
    }
}
