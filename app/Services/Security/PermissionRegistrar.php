<?php

namespace App\Services\Security;

use App\Models\Security\Permission;
use App\Models\Security\Role;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class PermissionRegistrar
{
    public const CACHE_KEY = 'moshtariyar_permissions';

    public function seedDefaults(?User $primaryAdmin = null): void
    {
        DB::transaction(function () use ($primaryAdmin): void {
            foreach ($this->defaultPermissions() as $permission) {
                Permission::query()->updateOrCreate(
                    ['name' => $permission['name']],
                    [
                        'display_name' => $permission['display_name'],
                        'group' => $permission['group'],
                        'description' => $permission['description'],
                        'is_active' => true,
                    ]
                );
            }

            $adminRole = Role::query()->updateOrCreate(
                ['name' => 'primary_admin'],
                [
                    'display_name' => 'مدیر اصلی',
                    'description' => 'دسترسی کامل به همه بخش‌های برنامه',
                    'is_system' => true,
                    'is_active' => true,
                ]
            );

            $adminRole->permissions()->sync(Permission::query()->pluck('id')->all());

            if ($primaryAdmin instanceof User) {
                $primaryAdmin->roles()->syncWithoutDetaching([$adminRole->id]);
            }
        });

        $this->refreshVersion();
    }

    public function refreshVersion(): void
    {
        Cache::forever($this->versionKey(), Str::uuid()->toString());
    }

    public function userCan(User $user, string $permission): bool
    {
        if ($user->is_primary_admin) {
            return true;
        }

        $permissions = Cache::remember($this->userCacheKey($user), 300, function () use ($user): array {
            return $user->roles()
                ->where('roles.is_active', true)
                ->with(['permissions' => fn ($query) => $query->where('permissions.is_active', true)])
                ->get()
                ->flatMap(fn (Role $role) => $role->permissions->pluck('name'))
                ->unique()
                ->values()
                ->all();
        });

        return in_array($permission, $permissions, true);
    }

    public function defaultPermissions(): array
    {
        return [
            ['name' => 'dashboard.view', 'display_name' => 'دیدن داشبورد', 'group' => 'داشبورد', 'description' => 'اجازه دیدن صفحه اصلی برنامه'],
            ['name' => 'users.view', 'display_name' => 'دیدن کاربران', 'group' => 'کاربران', 'description' => 'اجازه دیدن فهرست کاربران'],
            ['name' => 'users.create', 'display_name' => 'افزودن کاربر', 'group' => 'کاربران', 'description' => 'اجازه ساخت کاربر جدید'],
            ['name' => 'users.edit', 'display_name' => 'ویرایش کاربر', 'group' => 'کاربران', 'description' => 'اجازه ویرایش اطلاعات کاربران'],
            ['name' => 'users.delete', 'display_name' => 'حذف کاربر', 'group' => 'کاربران', 'description' => 'اجازه حذف کاربران'],
            ['name' => 'roles.view', 'display_name' => 'دیدن نقش‌ها', 'group' => 'دسترسی‌ها', 'description' => 'اجازه دیدن نقش‌ها و دسترسی‌ها'],
            ['name' => 'roles.manage', 'display_name' => 'مدیریت نقش‌ها', 'group' => 'دسترسی‌ها', 'description' => 'اجازه ساخت و تغییر نقش‌ها'],
            ['name' => 'customers.view', 'display_name' => 'دیدن مشتریان', 'group' => 'مشتریان', 'description' => 'اجازه دیدن مشتریان'],
            ['name' => 'customers.create', 'display_name' => 'افزودن مشتری', 'group' => 'مشتریان', 'description' => 'اجازه ساخت مشتری جدید'],
            ['name' => 'customers.edit', 'display_name' => 'ویرایش مشتری', 'group' => 'مشتریان', 'description' => 'اجازه ویرایش مشتریان'],
            ['name' => 'customers.delete', 'display_name' => 'حذف مشتری', 'group' => 'مشتریان', 'description' => 'اجازه حذف مشتریان'],
            ['name' => 'leads.view', 'display_name' => 'دیدن سرنخ‌ها', 'group' => 'سرنخ‌ها', 'description' => 'اجازه دیدن سرنخ‌ها'],
            ['name' => 'leads.create', 'display_name' => 'افزودن سرنخ', 'group' => 'سرنخ‌ها', 'description' => 'اجازه ساخت سرنخ جدید'],
            ['name' => 'leads.edit', 'display_name' => 'ویرایش سرنخ', 'group' => 'سرنخ‌ها', 'description' => 'اجازه ویرایش سرنخ‌ها'],
            ['name' => 'leads.delete', 'display_name' => 'حذف سرنخ', 'group' => 'سرنخ‌ها', 'description' => 'اجازه حذف سرنخ‌ها'],
            ['name' => 'tasks.view', 'display_name' => 'دیدن کارها', 'group' => 'کارها', 'description' => 'اجازه دیدن کارها'],
            ['name' => 'tasks.manage', 'display_name' => 'مدیریت کارها', 'group' => 'کارها', 'description' => 'اجازه ساخت و تغییر کارها'],
            ['name' => 'followups.view', 'display_name' => 'دیدن پیگیری‌ها', 'group' => 'پیگیری‌ها', 'description' => 'اجازه دیدن پیگیری‌ها'],
            ['name' => 'followups.manage', 'display_name' => 'مدیریت پیگیری‌ها', 'group' => 'پیگیری‌ها', 'description' => 'اجازه ساخت و تغییر پیگیری‌ها'],
            ['name' => 'notes.view', 'display_name' => 'دیدن یادداشت‌ها', 'group' => 'یادداشت‌ها', 'description' => 'اجازه دیدن یادداشت‌ها'],
            ['name' => 'notes.manage', 'display_name' => 'مدیریت یادداشت‌ها', 'group' => 'یادداشت‌ها', 'description' => 'اجازه ساخت و تغییر یادداشت‌ها'],
            ['name' => 'reports.view', 'display_name' => 'دیدن گزارش‌ها', 'group' => 'گزارش‌ها', 'description' => 'اجازه دیدن گزارش‌ها'],
            ['name' => 'settings.manage', 'display_name' => 'مدیریت تنظیمات', 'group' => 'تنظیمات', 'description' => 'اجازه تغییر تنظیمات برنامه'],
            ['name' => 'logs.view', 'display_name' => 'دیدن گزارش فعالیت', 'group' => 'امنیت', 'description' => 'اجازه دیدن فعالیت‌ها و گزارش‌های امنیتی'],
            ['name' => 'backups.manage', 'display_name' => 'مدیریت پشتیبان‌ها', 'group' => 'پشتیبان‌گیری', 'description' => 'اجازه ساخت و دریافت پشتیبان'],
            ['name' => 'products.view', 'display_name' => 'دیدن محصولات', 'group' => 'محصولات', 'description' => 'اجازه دیدن محصولات'],
            ['name' => 'products.manage', 'display_name' => 'مدیریت محصولات', 'group' => 'محصولات', 'description' => 'اجازه ساخت و تغییر محصولات'],
            ['name' => 'articles.view', 'display_name' => 'دیدن نوشته‌ها', 'group' => 'نوشته‌ها', 'description' => 'اجازه دیدن نوشته‌ها'],
            ['name' => 'articles.manage', 'display_name' => 'مدیریت نوشته‌ها', 'group' => 'نوشته‌ها', 'description' => 'اجازه ساخت و تغییر نوشته‌ها'],
            ['name' => 'messengers.manage', 'display_name' => 'مدیریت پیام‌رسان‌ها', 'group' => 'پیام‌رسان‌ها', 'description' => 'اجازه تنظیم کانال‌ها و پیام‌رسان‌ها'],
            ['name' => 'woocommerce.manage', 'display_name' => 'مدیریت اتصال فروشگاه', 'group' => 'فروشگاه', 'description' => 'اجازه تنظیم اتصال فروشگاه ووکامرس'],
        ];
    }

    private function userCacheKey(User $user): string
    {
        return self::CACHE_KEY.'.'.$this->version().'.user.'.$user->id;
    }

    private function version(): string
    {
        $version = Cache::get($this->versionKey());

        if (! is_string($version) || $version === '') {
            $this->refreshVersion();
            $version = Cache::get($this->versionKey());
        }

        return (string) $version;
    }

    private function versionKey(): string
    {
        return self::CACHE_KEY.'.version';
    }
}
