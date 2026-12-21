<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

class InstallerService
{
    public const LOCK_RELATIVE_PATH = 'app/installed.lock';

    public static function lockPath(): string
    {
        return storage_path(self::LOCK_RELATIVE_PATH);
    }

    public static function isInstalled(): bool
    {
        if (File::exists(self::lockPath())) {
            return true;
        }

        if (app()->runningUnitTests()) {
            return ! config('updater.enforce_installer_in_tests', false);
        }

        return (bool) config('updater.app_installed', false);
    }

    /**
     * @return array<string, mixed>
     */
    public function checkRequirements(): array
    {
        $phpPassed = version_compare(PHP_VERSION, '8.3.0', '>=');

        $requiredExtensions = [
            'pdo_mysql',
            'mbstring',
            'openssl',
            'curl',
            'intl',
            'zip',
            'fileinfo',
            'bcmath',
            'xml',
            'ctype',
            'json',
        ];

        $extensions = [];
        foreach ($requiredExtensions as $ext) {
            $extensions[] = [
                'name' => $ext,
                'passed' => extension_loaded($ext),
            ];
        }

        $envPath = base_path('.env');
        $envWritable = File::exists($envPath)
            ? is_writable($envPath)
            : is_writable(base_path());

        $paths = [
            '.env' => $envWritable,
            'storage/' => is_writable(storage_path()),
            'storage/app/' => is_writable(storage_path('app')),
            'storage/framework/' => is_writable(storage_path('framework')),
            'storage/logs/' => is_writable(storage_path('logs')),
            'bootstrap/cache/' => is_writable(base_path('bootstrap/cache')),
        ];

        $permissions = [];
        foreach ($paths as $label => $writable) {
            $permissions[] = [
                'path' => $label,
                'passed' => $writable,
            ];
        }

        $allPassed = $phpPassed
            && collect($extensions)->every('passed')
            && collect($permissions)->every('passed');

        return [
            'php' => [
                'required' => '8.3+',
                'current' => PHP_VERSION,
                'passed' => $phpPassed,
            ],
            'extensions' => $extensions,
            'permissions' => $permissions,
            'all_passed' => $allPassed,
        ];
    }

    public function resolveSafeSqlitePath(string $rawPath): string
    {
        $trimmed = trim($rawPath);

        if ($trimmed === ':memory:') {
            if (app()->runningUnitTests()) {
                return ':memory:';
            }
            throw new RuntimeException('Bellek içi SQLite yalnızca test ortamında kullanılabilir.');
        }

        if ($trimmed === '' || preg_match('/[\r\n\0]/', $trimmed) || str_contains($trimmed, '..')) {
            throw new RuntimeException('Geçersiz SQLite dosya yolu.');
        }

        $extension = strtolower(pathinfo($trimmed, PATHINFO_EXTENSION));
        if (! in_array($extension, ['sqlite', 'sqlite3', 'db'], true)) {
            throw new RuntimeException('SQLite dosyası yalnızca .sqlite, .sqlite3 veya .db uzantılı olabilir.');
        }

        $databaseDir = realpath(database_path());
        if ($databaseDir === false) {
            throw new RuntimeException('Veritabanı dizini bulunamadı.');
        }

        $fileName = basename(str_replace('\\', '/', $trimmed));
        if ($fileName === '' || ! preg_match('/^[A-Za-z0-9._-]+$/', $fileName)) {
            throw new RuntimeException('SQLite dosya adı geçersiz karakterler içeriyor.');
        }

        return $databaseDir.DIRECTORY_SEPARATOR.$fileName;
    }

    /**
     * @param  array<string, mixed>  $db
     * @return array{ok: bool, message: string}
     */
    public function testDatabaseConnection(array $db): array
    {
        $driver = (string) ($db['connection'] ?? 'mysql');

        try {
            if ($driver === 'sqlite') {
                $dbPath = $this->resolveSafeSqlitePath((string) ($db['database'] ?? 'database.sqlite'));
                if ($dbPath !== ':memory:' && ! File::exists($dbPath)) {
                    File::put($dbPath, '');
                }
                new PDO("sqlite:{$dbPath}");

                return ['ok' => true, 'message' => 'SQLite veritabanı bağlantısı başarılı!'];
            }

            $host = trim((string) ($db['host'] ?? '127.0.0.1'));
            $port = (int) ($db['port'] ?? 3306);
            $database = trim((string) ($db['database'] ?? ''));
            $username = trim((string) ($db['username'] ?? ''));
            $password = (string) ($db['password'] ?? '');

            if ($database === '' || $username === '') {
                return ['ok' => false, 'message' => 'Veritabanı adı ve kullanıcı adı zorunludur.'];
            }

            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
            $pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 5,
            ]);
            $pdo->query('SELECT 1');

            return ['ok' => true, 'message' => 'MySQL veritabanı bağlantısı başarılı!'];
        } catch (Throwable $e) {
            Log::warning('Installer veritabanı bağlantı testi başarısız oldu.', ['error' => $e->getMessage()]);

            return ['ok' => false, 'message' => 'Veritabanına bağlanılamadı: '.$e->getMessage()];
        }
    }

    /**
     * @param  array<string, string|int|bool|null>  $values
     */
    public function updateEnvironmentFile(array $values): void
    {
        $envPath = base_path('.env');
        $examplePath = base_path('.env.example');

        if (! File::exists($envPath)) {
            File::exists($examplePath) ? File::copy($examplePath, $envPath) : File::put($envPath, '');
        }

        $content = File::get($envPath);

        if (! preg_match('/^APP_KEY=base64:.+$/m', $content)) {
            $values['APP_KEY'] = 'base64:'.base64_encode(random_bytes(32));
        }

        foreach ($values as $key => $rawValue) {
            if (! preg_match('/^[A-Z0-9_]+$/', (string) $key)) {
                throw new InvalidArgumentException("Geçersiz ortam değişkeni anahtarı: {$key}");
            }

            $formatted = $this->formatEnvValue($rawValue);
            $pattern = '/^#?\s*'.preg_quote($key, '/').'=.*$/m';

            if (preg_match($pattern, $content)) {
                $content = (string) preg_replace_callback($pattern, static fn (): string => "{$key}={$formatted}", $content, 1);
            } else {
                $content = rtrim($content).PHP_EOL."{$key}={$formatted}".PHP_EOL;
            }
        }

        if (File::put($envPath, $content) === false) {
            throw new RuntimeException('.env dosyasına yazılamadı.');
        }
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    public function markAsInstalled(array $meta = []): void
    {
        File::ensureDirectoryExists(dirname(self::lockPath()));

        $payload = array_merge([
            'installed_at' => now()->toIso8601String(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ], $meta);

        File::put(self::lockPath(), json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function formatEnvValue(string|int|bool|null $value): string
    {
        if ($value === null) {
            return '';
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        $string = (string) $value;
        if ($string === '') {
            return '';
        }
        if (preg_match('/[\s#"\'\\\\$]/', $string)) {
            $escaped = str_replace(['\\', '"', '$'], ['\\\\', '\\"', '\\$'], $string);

            return "\"{$escaped}\"";
        }

        return $string;
    }
}
