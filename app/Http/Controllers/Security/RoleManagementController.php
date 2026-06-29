<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\Security\Permission;
use App\Models\Security\Role;
use App\Services\Security\PermissionRegistrar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class RoleManagementController extends Controller
{
    public function index(): View
    {
        return view('security.roles.index', [
            'pageTitle' => 'مدیریت نقش‌ها',
            'roles' => Role::query()->withCount('users', 'permissions')->latest('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('security.roles.create', [
            'pageTitle' => 'افزودن نقش',
            'permissions' => $this->groupedPermissions(),
        ]);
    }

    public function store(Request $request, PermissionRegistrar $registrar): RedirectResponse
    {
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', Rule::in(['1', '0'])],
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::query()->create([
            'name' => $this->makeRoleName($data['display_name']),
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'is_system' => false,
            'is_active' => $data['is_active'] === '1',
        ]);

        $role->permissions()->sync($data['permissions'] ?? []);
        $registrar->refreshVersion();

        return redirect()->route('security.roles.index')->with('success', 'نقش جدید با موفقیت ساخته شد.');
    }

    public function edit(Role $role): View
    {
        return view('security.roles.edit', [
            'pageTitle' => 'ویرایش نقش',
            'role' => $role->load('permissions'),
            'permissions' => $this->groupedPermissions(),
            'selectedPermissions' => $role->permissions->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Role $role, PermissionRegistrar $registrar): RedirectResponse
    {
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', Rule::in(['1', '0'])],
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->fill([
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'is_active' => $role->is_system ? true : $data['is_active'] === '1',
        ])->save();

        if (! $role->is_system) {
            $role->permissions()->sync($data['permissions'] ?? []);
        }

        $registrar->refreshVersion();

        return redirect()->route('security.roles.index')->with('success', 'نقش با موفقیت ذخیره شد.');
    }

    public function toggleStatus(Role $role, PermissionRegistrar $registrar): RedirectResponse
    {
        if ($role->is_system) {
            return back()->with('error', 'نقش سیستمی را نمی‌توان غیرفعال کرد.');
        }

        $role->forceFill([
            'is_active' => ! $role->is_active,
        ])->save();

        $registrar->refreshVersion();

        return back()->with('success', 'وضعیت نقش تغییر کرد.');
    }

    private function groupedPermissions(): array
    {
        return Permission::query()
            ->where('is_active', true)
            ->orderBy('group')
            ->orderBy('display_name')
            ->get()
            ->groupBy('group')
            ->all();
    }

    private function makeRoleName(string $displayName): string
    {
        $base = Str::slug($displayName, '_');

        if ($base === '') {
            $base = 'role';
        }

        $name = $base;
        $counter = 1;

        while (Role::query()->where('name', $name)->exists()) {
            $counter++;
            $name = $base.'_'.$counter;
        }

        return $name;
    }
}
