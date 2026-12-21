<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\InstallerService;
use Database\Seeders\AlazContentSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class InstallerController extends Controller
{
    public function __construct(
        private readonly InstallerService $installer,
    ) {}

    public function welcome(): View
    {
        return view('installer.welcome', [
            'step' => 1,
            'requirements' => $this->installer->checkRequirements(),
        ]);
    }

    public function database(Request $request): View
    {
        $saved = $request->session()->get('installer_db', []);

        return view('installer.database', [
            'step' => 2,
            'defaults' => [
                'app_name' => $saved['app_name'] ?? 'Alaz Development',
                'app_url' => $saved['app_url'] ?? $request->getSchemeAndHttpHost(),
                'github_token' => '',
                'db_connection' => $saved['db_connection'] ?? 'mysql',
                'db_host' => $saved['db_host'] ?? '127.0.0.1',
                'db_port' => $saved['db_port'] ?? '3306',
                'db_database' => $saved['db_database'] ?? '',
                'db_username' => $saved['db_username'] ?? '',
                'db_password' => '',
            ],
        ]);
    }

    public function testDatabase(Request $request): JsonResponse
    {
        $data = $request->validate([
            'db_connection' => ['required', 'in:mysql,sqlite'],
            'db_host' => ['nullable', 'string', 'max:255'],
            'db_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'db_database' => ['nullable', 'string', 'max:255'],
            'db_username' => ['nullable', 'string', 'max:255'],
            'db_password' => ['nullable', 'string', 'max:255'],
        ]);

        $result = $this->installer->testDatabaseConnection([
            'connection' => $data['db_connection'],
            'host' => $data['db_host'] ?? '127.0.0.1',
            'port' => $data['db_port'] ?? 3306,
            'database' => $data['db_database'] ?? '',
            'username' => $data['db_username'] ?? '',
            'password' => $data['db_password'] ?? '',
        ]);

        return response()->json($result, $result['ok'] ? 200 : 422);
    }

    public function saveDatabase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:100'],
            'app_url' => ['required', 'url', 'max:255'],
            'github_token' => ['nullable', 'string', 'max:500'],
            'db_connection' => ['required', 'in:mysql,sqlite'],
            'db_host' => ['required_if:db_connection,mysql', 'nullable', 'string', 'max:255'],
            'db_port' => ['required_if:db_connection,mysql', 'nullable', 'integer', 'min:1', 'max:65535'],
            'db_database' => ['required', 'string', 'max:255'],
            'db_username' => ['required_if:db_connection,mysql', 'nullable', 'string', 'max:255'],
            'db_password' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['db_connection'] === 'sqlite') {
            try {
                $validated['db_database'] = $this->installer->resolveSafeSqlitePath($validated['db_database']);
            } catch (Throwable $e) {
                return back()->withInput($request->except(['db_password', 'github_token']))->withErrors(['db_database' => $e->getMessage()]);
            }
        }

        $test = $this->installer->testDatabaseConnection([
            'connection' => $validated['db_connection'],
            'host' => $validated['db_host'] ?? '127.0.0.1',
            'port' => $validated['db_port'] ?? 3306,
            'database' => $validated['db_database'],
            'username' => $validated['db_username'] ?? '',
            'password' => $validated['db_password'] ?? '',
        ]);

        if (! $test['ok']) {
            return back()->withInput($request->except(['db_password', 'github_token']))->withErrors(['db_connection' => $test['message']]);
        }

        if (! app()->runningUnitTests()) {
            $envPayload = [
                'APP_NAME' => $validated['app_name'],
                'APP_ENV' => 'production',
                'APP_DEBUG' => false,
                'APP_URL' => rtrim($validated['app_url'], '/'),
                'APP_LOCALE' => 'tr',
                'APP_FALLBACK_LOCALE' => 'tr',
                'APP_TIMEZONE' => 'Europe/Istanbul',
                'DB_CONNECTION' => $validated['db_connection'],
                'DB_HOST' => $validated['db_host'] ?? '127.0.0.1',
                'DB_PORT' => $validated['db_port'] ?? 3306,
                'DB_DATABASE' => $validated['db_database'],
                'DB_USERNAME' => $validated['db_username'] ?? '',
                'DB_PASSWORD' => $validated['db_password'] ?? '',
                'SESSION_DRIVER' => 'file',
                'CACHE_STORE' => 'file',
            ];

            if (filled($validated['github_token'] ?? null)) {
                $envPayload['UPDATER_GITHUB_TOKEN'] = trim($validated['github_token']);
            }

            $this->installer->updateEnvironmentFile($envPayload);
        }

        $sessionConfig = $validated;
        unset($sessionConfig['github_token']);
        $request->session()->put('installer_db', $sessionConfig);

        return redirect()->route('installer.admin');
    }

    public function admin(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('installer_db')) {
            return redirect()->route('installer.database');
        }

        return view('installer.admin', [
            'step' => 3,
            'dbConfig' => $request->session()->get('installer_db'),
        ]);
    }

    public function finish(Request $request): RedirectResponse
    {
        $dbConfig = $request->session()->get('installer_db');
        if (! is_array($dbConfig)) {
            return redirect()->route('installer.database');
        }

        $validated = $request->validate([
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255'],
            'admin_password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'admin_name.required' => 'Yönetici adı zorunludur.',
            'admin_email.required' => 'Yönetici e-posta adresi zorunludur.',
            'admin_email.email' => 'Geçerli bir e-posta adresi girin.',
            'admin_password.required' => 'Şifre belirlemeniz zorunludur.',
            'admin_password.confirmed' => 'Şifreler birbiriyle eşleşmiyor.',
            'admin_password.min' => 'Şifre en az 8 karakter olmalıdır.',
        ]);

        try {
            if (! app()->runningUnitTests()) {
                $driver = (string) ($dbConfig['db_connection'] ?? 'mysql');
                config(['database.default' => $driver]);
                if ($driver === 'sqlite') {
                    config(['database.connections.sqlite.database' => $dbConfig['db_database']]);
                } else {
                    config([
                        'database.connections.mysql.host' => $dbConfig['db_host'] ?? '127.0.0.1',
                        'database.connections.mysql.port' => $dbConfig['db_port'] ?? 3306,
                        'database.connections.mysql.database' => $dbConfig['db_database'],
                        'database.connections.mysql.username' => $dbConfig['db_username'] ?? '',
                        'database.connections.mysql.password' => $dbConfig['db_password'] ?? '',
                    ]);
                }
                DB::purge($driver);
                DB::reconnect($driver);
            }

            Artisan::call('migrate', ['--force' => true]);

            if (User::query()->exists()) {
                return back()
                    ->withInput($request->except(['admin_password', 'admin_password_confirmation']))
                    ->withErrors(['install' => 'Bu veritabanında zaten bir yönetici hesabı bulunuyor. Mevcut hesaplar kurulum sihirbazı ile değiştirilemez.']);
            }

            User::query()->create([
                'name' => trim($validated['admin_name']),
                'email' => mb_strtolower(trim($validated['admin_email'])),
                'password' => Hash::make($validated['admin_password']),
                'email_verified_at' => now(),
            ]);

            Artisan::call('db:seed', ['--class' => AlazContentSeeder::class, '--force' => true]);

            if (! app()->runningUnitTests()) {
                try {
                    Artisan::call('storage:link');
                    Artisan::call('filament:assets');
                    Artisan::call('config:clear');
                    Artisan::call('view:clear');
                } catch (Throwable) {
                }
            }

            $this->installer->markAsInstalled([
                'app_name' => $dbConfig['app_name'] ?? 'Alaz Development',
                'admin_email' => mb_strtolower(trim($validated['admin_email'])),
            ]);

            $request->session()->forget('installer_db');
            $request->session()->flash('install_completed', [
                'app_name' => $dbConfig['app_name'] ?? 'Alaz Development',
                'admin_email' => mb_strtolower(trim($validated['admin_email'])),
            ]);

            return redirect()->route('installer.complete');
        } catch (Throwable $e) {
            Log::error('Kurulum tamamlanırken hata oluştu.', ['exception' => $e->getMessage()]);

            return back()->withErrors(['install' => 'Kurulum hatası: '.$e->getMessage()]);
        }
    }

    public function complete(Request $request): View|RedirectResponse
    {
        $summary = $request->session()->get('install_completed');
        if (! is_array($summary)) {
            return redirect('/admin');
        }

        return view('installer.complete', [
            'step' => 4,
            'summary' => $summary,
        ]);
    }
}
