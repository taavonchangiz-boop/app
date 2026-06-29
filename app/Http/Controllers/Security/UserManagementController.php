<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\Security\Role;
use App\Models\User;
use App\Services\Security\PermissionRegistrar;
use App\Support\PersianNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

final class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $users = User::query()
            ->with('roles')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('security.users.index', [
            'pageTitle' => 'مدیریت کاربران',
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('security.users.create', [
            'pageTitle' => 'افزودن کاربر',
            'roles' => Role::query()->where('is_active', true)->orderBy('display_name')->get(),
        ]);
    }

    public function store(Request $request, PermissionRegistrar $registrar): RedirectResponse
    {
        $request->merge([
            'mobile' => PersianNumber::normalize($request->input('mobile')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'mobile' => ['nullable', 'string', 'max:20', 'unique:users,mobile'],
            'password' => ['required', 'confirmed', 'min:8', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'roles' => ['array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'mobile' => $data['mobile'] ?? null,
            'password' => Hash::make($data['password']),
            'status' => $data['status'],
            'is_primary_admin' => false,
        ]);

        $user->roles()->sync($data['roles'] ?? []);
        $registrar->refreshVersion();

        return redirect()->route('security.users.index')->with('success', 'کاربر جدید با موفقیت ساخته شد.');
    }

    public function edit(User $user): View
    {
        return view('security.users.edit', [
            'pageTitle' => 'ویرایش کاربر',
            'user' => $user->load('roles'),
            'roles' => Role::query()->where('is_active', true)->orderBy('display_name')->get(),
            'selectedRoles' => $user->roles->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, User $user, PermissionRegistrar $registrar): RedirectResponse
    {
        $request->merge([
            'mobile' => PersianNumber::normalize($request->input('mobile')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'mobile' => ['nullable', 'string', 'max:20', Rule::unique('users', 'mobile')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', 'min:8', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'roles' => ['array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        if ($user->is_primary_admin) {
            $data['status'] = 'active';
        }

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'mobile' => $data['mobile'] ?? null,
            'status' => $data['status'],
        ]);

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        if (! $user->is_primary_admin) {
            $user->roles()->sync($data['roles'] ?? []);
        }

        $registrar->refreshVersion();

        return redirect()->route('security.users.index')->with('success', 'اطلاعات کاربر با موفقیت ذخیره شد.');
    }

    public function toggleStatus(User $user, PermissionRegistrar $registrar): RedirectResponse
    {
        if ($user->is_primary_admin) {
            return back()->with('error', 'مدیر اصلی را نمی‌توان غیرفعال کرد.');
        }

        $user->forceFill([
            'status' => $user->status === 'active' ? 'inactive' : 'active',
        ])->save();

        $registrar->refreshVersion();

        return back()->with('success', 'وضعیت کاربر تغییر کرد.');
    }
}
