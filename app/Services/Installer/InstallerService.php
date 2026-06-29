<?php

namespace App\Services\Installer;

use App\Models\User;
use App\Services\Security\PermissionRegistrar;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use PDO;
use Throwable;

final class InstallerService
{
    public function isInstalled(): bool
    {
        return File::exists(storage_path('app/installed.lock'));
    }

    public function requirements(): array
    {
        return [
            [
                'title' => 'نسخه زبان برنامه',
                'status' => version_compare(PHP_VERSION, '8.3.0', '>='),
                'current' => $this->toPersian(PHP_VERSION),
                'hint' => 'نسخه مورد نیاز ۸.۳ یا بالاتر است.',
            ],
            [
                'title' => 'افزونه پایگاه داده',
                'status' => extension_loaded('pdo_mysql'),
                'current' => extension_loaded('pdo_mysql') ? 'فعال' : 'غیرفعال',
                'hint' => 'برای اتصال برنامه به پایگاه داده لازم است.',
            ],
            [
                'title' => 'افزونه رمزنگاری',
                'status' => extension_loaded('openssl'),
                'current' => extension_loaded('openssl') ? 'فعال' : 'غیرفعال',
                'hint' => 'برای امنیت برنامه لازم است.',
            ],
            [
                'title' => 'افزونه متن چندزبانه',
                'status' => extension_loaded('mbstring'),
                'current' => extension_loaded('mbstring') ? 'فعال' : 'غیرفعال',
                'hint' => 'برای پردازش درست متن فارسی لازم است.',
            ],
            [
                'title' => 'افزونه پرونده فشرده',
                'status' => extension_loaded('zip'),
                'current' => extension_loaded('zip') ? 'فعال' : 'غیرفعال',
                'hint' => 'برای بسته‌ها، خروجی‌ها و پشتیبان‌گیری لازم می‌شود.',
            ],
            [
                'title' => 'اجازه نوشتن در پوشه ذخیره‌سازی',
                'status' => is_writable(storage_path()),
                'current' => is_writable(storage_path()) ? 'مجاز' : 'غیرمجاز',
                'hint' => 'برنامه باید بتواند پرونده‌های موقت و گزارش‌ها را ذخیره کند.',
            ],
            [
                'title' => 'اجازه نوشتن در پوشه راه‌اندازی',
                'status' => is_writable(base_path('bootstrap')),
                'current' => is_writable(base_path('bootstrap')) ? 'مجاز' : 'غیرمجاز',
                'hint' => 'برای آماده‌سازی حافظه موقت برنامه لازم است.',
            ],
        ];
    }

    public function requirementsPassed(): bool
    {
        foreach ($this->requirements() as $requirement) {
            if ($requirement['status'] !== true) {
                return false;
            }
        }

        return true;
    }

    public function testDatabase(array $data): array
    {
        try {
            new PDO(
                sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $data['host'], $data['port'], $data['database']),
                $data['username'],
                $data['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]
            );

            return ['status' => true, 'message' => 'اتصال به پایگاه داده با موفقیت انجام شد.'];
        } catch (Throwable) {
            return ['status' => false, 'message' => 'اتصال به پایگاه داده انجام نشد. لطفاً اطلاعات را بررسی کنید.'];
        }
    }

    public function saveStepData(string $step, array $data): void
    {
        File::ensureDirectoryExists(storage_path('app/installer'));
        File::put(storage_path("app/installer/{$step}.php"), '<?php return '.var_export($data, true).';'.PHP_EOL);
    }

    public function getStepData(string $step): array
    {
        $path = storage_path("app/installer/{$step}.php");

        if (! File::exists($path)) {
            return [];
        }

        return require $path;
    }

    public function writeEnvironmentFile(): string
    {
        $database = $this->getStepData('database');
        $application = $this->getStepData('application');
        $appKey = $this->currentApplicationKey();

        $values = [
            'APP_NAME' => $application['name'] ?? 'مشتری‌یار',
            'APP_ENV' => 'production',
            'APP_KEY' => $appKey,
            'APP_DEBUG' => 'false',
            'APP_URL' => $application['url'] ?? url('/'),
            'APP_LOCALE' => 'fa',
            'APP_FALLBACK_LOCALE' => 'fa',
            'APP_FAKER_LOCALE' => 'fa_IR',
            'APP_TIMEZONE' => 'Asia/Tehran',
            'APP_MAINTENANCE_DRIVER' => 'file',
            'BCRYPT_ROUNDS' => '12',
            'LOG_CHANNEL' => 'stack',
            'LOG_STACK' => 'single',
            'LOG_LEVEL' => 'error',
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $database['host'] ?? '127.0.0.1',
            'DB_PORT' => $database['port'] ?? '3306',
            'DB_DATABASE' => $database['database'] ?? '',
            'DB_USERNAME' => $database['username'] ?? '',
            'DB_PASSWORD' => $database['password'] ?? '',
            'SESSION_DRIVER' => 'file',
            'SESSION_LIFETIME' => '120',
            'SESSION_ENCRYPT' => 'false',
            'SESSION_PATH' => '/',
            'SESSION_DOMAIN' => 'null',
            'BROADCAST_CONNECTION' => 'log',
            'FILESYSTEM_DISK' => 'local',
            'QUEUE_CONNECTION' => 'sync',
            'CACHE_STORE' => 'file',
            'MAIL_MAILER' => 'log',
            'MAIL_HOST' => '127.0.0.1',
            'MAIL_PORT' => '2525',
            'MAIL_USERNAME' => 'null',
            'MAIL_PASSWORD' => 'null',
            'MAIL_FROM_ADDRESS' => 'noreply@hoomanweb.ir',
            'MAIL_FROM_NAME' => $application['name'] ?? 'مشتری‌یار',
            'VITE_APP_NAME' => $application['name'] ?? 'مشتری‌یار',
        ];

        $lines = [];

        foreach ($values as $key => $value) {
            $lines[] = $key.'='.$this->formatEnvironmentValue((string) $value);
        }

        File::put(base_path('.env'), implode(PHP_EOL, $lines).PHP_EOL);

        return $appKey;
    }

    public function runInitialization(): array
    {
        try {
            $database = $this->getStepData('database');
            $admin = $this->getStepData('admin');

            if ($database === [] || $admin === []) {
                return ['status' => false, 'message' => 'اطلاعات نصب کامل نیست. لطفاً مراحل نصب را دوباره بررسی کنید.'];
            }

            $appKey = $this->writeEnvironmentFile();
            $this->setRuntimeConfiguration($database, $appKey);

            Artisan::call('config:clear');

            if (File::exists(database_path('migrations'))) {
                Artisan::call('migrate', ['--force' => true]);
            }

            $primaryAdmin = User::query()->updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'mobile' => $admin['mobile'] ?? null,
                    'password' => $admin['password'],
                    'status' => 'active',
                    'is_primary_admin' => true,
                ]
            );

            app(PermissionRegistrar::class)->seedDefaults($primaryAdmin);

            File::put(storage_path('app/installed.lock'), 'installed at '.now()->toIso8601String());
            File::deleteDirectory(storage_path('app/installer'));

            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');

            return ['status' => true, 'message' => 'نصب برنامه با موفقیت کامل شد.'];
        } catch (Throwable $exception) {
            report($exception);

            return ['status' => false, 'message' => 'نصب کامل نشد. لطفاً گزارش خطا را برای بررسی ارسال کنید.'];
        }
    }

    private function setRuntimeConfiguration(array $database, string $appKey): void
    {
        Config::set('app.key', $appKey);
        Config::set('app.env', 'production');
        Config::set('app.debug', false);
        Config::set('database.default', 'mysql');
        Config::set('database.connections.mysql.host', $database['host'] ?? '127.0.0.1');
        Config::set('database.connections.mysql.port', $database['port'] ?? '3306');
        Config::set('database.connections.mysql.database', $database['database'] ?? '');
        Config::set('database.connections.mysql.username', $database['username'] ?? '');
        Config::set('database.connections.mysql.password', $database['password'] ?? '');
        Config::set('session.driver', 'file');
        Config::set('cache.default', 'file');
        Config::set('queue.default', 'sync');
    }

    private function currentApplicationKey(): string
    {
        $key = (string) env('APP_KEY', '');

        if ($key !== '') {
            return $key;
        }

        return 'base64:'.base64_encode(random_bytes(32));
    }

    private function formatEnvironmentValue(string $value): string
    {
        if ($value === 'true' || $value === 'false' || $value === 'null' || is_numeric($value)) {
            return $value;
        }

        return '"'.str_replace('"', '\\"', $value).'"';
    }

    private function toPersian(string $value): string
    {
        return strtr($value, [
            '0' => '۰',
            '1' => '۱',
            '2' => '۲',
            '3' => '۳',
            '4' => '۴',
            '5' => '۵',
            '6' => '۶',
            '7' => '۷',
            '8' => '۸',
            '9' => '۹',
        ]);
    }
}
