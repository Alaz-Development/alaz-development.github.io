<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;
use Throwable;
use ZipArchive;

class SelfUpdateService
{
    private const CACHE_KEY_LATEST = 'self_updater_latest_release';

    private const LOCK_KEY = 'self_updater_running_lock';

    /** @var list<string> */
    private const ALLOWED_DOWNLOAD_HOSTS = [
        'api.github.com',
        'github.com',
        'codeload.github.com',
        'objects.githubusercontent.com',
        'release-assets.githubusercontent.com',
    ];

    public static function normalizeVersion(?string $raw): string
    {
        $clean = ltrim(trim((string) $raw), 'vV');

        return preg_replace('/[^0-9A-Za-z.\-+]/', '', $clean) ?: '';
    }

    public function currentVersion(?string $basePath = null): string
    {
        $root = $basePath ?? base_path();
        $versionFile = $root.DIRECTORY_SEPARATOR.'version.json';

        if (File::exists($versionFile)) {
            $decoded = json_decode((string) File::get($versionFile), true);
            if (is_array($decoded) && is_string($decoded['version'] ?? null) && trim($decoded['version']) !== '') {
                return self::normalizeVersion($decoded['version']);
            }
        }

        return self::normalizeVersion((string) config('updater.fallback_version', '1.0.0')) ?: '1.0.0';
    }

    public function repositoryName(): string
    {
        $owner = trim((string) config('updater.github_owner', ''));
        $repo = trim((string) config('updater.github_repo', ''));

        return "{$owner}/{$repo}";
    }

    public function hasCachedUpdate(): bool
    {
        $cached = Cache::get(self::CACHE_KEY_LATEST);

        if (! is_array($cached) || empty($cached['version'])) {
            return false;
        }

        return version_compare((string) $cached['version'], $this->currentVersion(), '>');
    }

    /**
     * @return array{ready: bool, php_version: string, free_disk_mb: ?int, checks: array<int, array{label: string, passed: bool, detail: string}>}
     */
    public function checkEnvironment(?string $basePath = null): array
    {
        $root = $basePath ?? base_path();
        $updaterDir = storage_path('app/updater');
        $vendorPath = $root.DIRECTORY_SEPARATOR.'vendor';

        $freeMb = null;
        if (function_exists('disk_free_space')) {
            try {
                $bytes = @disk_free_space($root);
                if (is_float($bytes) || is_int($bytes)) {
                    $freeMb = (int) floor($bytes / 1024 / 1024);
                }
            } catch (Throwable) {
                $freeMb = null;
            }
        }

        $checks = [
            [
                'label' => 'PHP ZipArchive Eklentisi',
                'passed' => class_exists(ZipArchive::class),
                'detail' => class_exists(ZipArchive::class) ? 'Aktif' : 'Eksik (zip eklentisi gerekli)',
            ],
            [
                'label' => 'PHP cURL & OpenSSL',
                'passed' => extension_loaded('curl') && extension_loaded('openssl'),
                'detail' => (extension_loaded('curl') && extension_loaded('openssl')) ? 'Aktif' : 'Eksik',
            ],
            [
                'label' => 'Proje Kök Dizini Yazma İzni',
                'passed' => is_writable($root),
                'detail' => is_writable($root) ? 'Yazılabilir' : 'Yazma izni yok',
            ],
            [
                'label' => 'vendor/ Klasörü Yazma İzni',
                'passed' => File::exists($vendorPath) ? is_writable($vendorPath) : is_writable($root),
                'detail' => (File::exists($vendorPath) ? is_writable($vendorPath) : is_writable($root))
                    ? 'Yazılabilir (otomatik vendor güncellemesi desteklenir)'
                    : 'Yazma izni yok',
            ],
            [
                'label' => 'storage/app/ & bootstrap/cache/ İzinleri',
                'passed' => (File::exists($updaterDir) ? is_writable($updaterDir) : is_writable(storage_path('app')))
                    && is_writable($root.DIRECTORY_SEPARATOR.'bootstrap'.DIRECTORY_SEPARATOR.'cache'),
                'detail' => is_writable(storage_path('app')) ? 'Yazılabilir' : 'Yazma izni yok',
            ],
        ];

        return [
            'ready' => collect($checks)->every('passed'),
            'php_version' => PHP_VERSION,
            'free_disk_mb' => $freeMb,
            'checks' => $checks,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function checkForUpdate(bool $forceRefresh = false, ?string $basePath = null): array
    {
        [$owner, $repo] = $this->assertValidRepository();
        $ttlMinutes = max(1, (int) config('updater.cache_minutes', 15));

        if ($forceRefresh) {
            Cache::forget(self::CACHE_KEY_LATEST);
        }

        $release = Cache::remember(self::CACHE_KEY_LATEST, now()->addMinutes($ttlMinutes), function () use ($owner, $repo): array {
            $url = "https://api.github.com/repos/{$owner}/{$repo}/releases/latest";
            $response = $this->githubClient()->get($url);

            if ($response->status() === 404) {
                throw new RuntimeException(
                    "GitHub deposunda ({$owner}/{$repo}) henüz yayınlanmış bir Release bulunamadı. GitHub'da bir sürüm (tag/release) oluşturun."
                );
            }

            if ($response->failed()) {
                throw new RuntimeException(
                    "GitHub sürüm bilgisi alınamadı ({$owner}/{$repo}): HTTP {$response->status()}"
                );
            }

            return $this->parseReleasePayload($response->json());
        });

        $current = $this->currentVersion($basePath);
        $latest = (string) $release['version'];

        return [
            'current_version' => $current,
            'latest_version' => $latest,
            'has_update' => $latest !== '' && version_compare($latest, $current, '>'),
            'tag_name' => (string) $release['tag_name'],
            'release_name' => (string) $release['name'],
            'release_notes' => (string) $release['body'],
            'published_at' => $release['published_at'],
            'html_url' => $release['html_url'],
            'includes_vendor' => (bool) $release['includes_vendor'],
            'download_type' => (string) $release['download_type'],
            'download_url' => (string) $release['download_url'],
            'checksum_url' => $release['checksum_url'],
            'file_name' => (string) $release['file_name'],
            'file_size' => $release['file_size'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function applyUpdate(?string $targetBasePath = null, bool $runPostUpdateCommands = true): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive eklentisi yüklü değil.');
        }

        $lock = Cache::lock(self::LOCK_KEY, 300);
        if (! $lock->get()) {
            throw new RuntimeException('Şu anda devam eden başka bir güncelleme işlemi bulunuyor. Lütfen tamamlanmasını bekleyin.');
        }

        $targetBase = rtrim($targetBasePath ?? base_path(), DIRECTORY_SEPARATOR);
        $workRoot = storage_path('app/updater');
        $runId = now()->format('Ymd_His').'_'.bin2hex(random_bytes(4));
        $downloadDir = $workRoot.DIRECTORY_SEPARATOR.'downloads';
        $stagingDir = $workRoot.DIRECTORY_SEPARATOR.'staging'.DIRECTORY_SEPARATOR.$runId;
        $backupDir = $workRoot.DIRECTORY_SEPARATOR.'backups'.DIRECTORY_SEPARATOR.$runId;
        $zipPath = $downloadDir.DIRECTORY_SEPARATOR."update_{$runId}.zip";

        $steps = [];

        try {
            if (function_exists('set_time_limit')) {
                @set_time_limit(300);
            }

            $fromVersion = $this->currentVersion($targetBase);
            $release = $this->checkForUpdate(forceRefresh: true, basePath: $targetBase);
            $steps[] = "GitHub son sürümü doğrulandı: {$release['tag_name']} (".($release['includes_vendor'] ? 'tam paket, vendor dahil' : 'kaynak kod paketi').').';

            $this->assertAllowedDownloadUrl($release['download_url']);

            File::ensureDirectoryExists($downloadDir);
            File::ensureDirectoryExists($stagingDir);
            File::ensureDirectoryExists($backupDir);

            $this->downloadFile(
                url: $release['download_url'],
                destination: $zipPath,
                acceptHeader: $release['download_type'] === 'asset'
                    ? 'application/octet-stream'
                    : 'application/vnd.github+json',
            );
            $steps[] = 'Güncelleme paketi indirildi ('.number_format((int) filesize($zipPath) / 1024 / 1024, 2).' MB).';

            $checksumVerified = false;
            if (is_string($release['checksum_url']) && $release['checksum_url'] !== '') {
                $this->assertAllowedDownloadUrl($release['checksum_url']);
                $expectedHash = $this->downloadChecksum($release['checksum_url']);
                $actualHash = hash_file('sha256', $zipPath);

                if (! is_string($actualHash) || ! hash_equals(strtolower($expectedHash), strtolower($actualHash))) {
                    throw new RuntimeException('İndirilen paketin SHA-256 bütünlük doğrulaması başarısız oldu! Güncelleme güvenlik gereği iptal edildi.');
                }

                $checksumVerified = true;
                $steps[] = 'SHA-256 bütünlük doğrulaması başarılı.';
            }

            $sourceRoot = $this->extractAndValidateZip($zipPath, $stagingDir);
            $steps[] = 'ZIP arşivi güvenlik taramasından geçti ve geçici alana açıldı.';

            $this->backupMetadataFiles($targetBase, $backupDir);
            $steps[] = "Kritik dosyalar yedeklendi (storage/app/updater/backups/{$runId}).";

            $stagedVendor = $sourceRoot.DIRECTORY_SEPARATOR.'vendor';
            $vendorUpdated = false;
            if (File::isDirectory($stagedVendor)) {
                $this->swapVendorDirectory($stagedVendor, $targetBase);
                $vendorUpdated = true;
                $steps[] = 'vendor/ bağımlılık klasörü atomik olarak güncellendi.';
            } else {
                $steps[] = 'Pakette vendor/ klasörü yer almadığından mevcut vendor/ korundu.';
            }

            $filesCopied = $this->syncApplicationFiles($sourceRoot, $targetBase);
            $steps[] = "{$filesCopied} uygulama dosyası güncellendi (.env, storage, app-ads.txt ve veritabanı dosyaları korundu).";

            $this->stampVersionFile($targetBase, $release['latest_version'], $release['published_at']);

            $migrationOutput = '';
            if ($runPostUpdateCommands) {
                $this->clearBootstrapCaches($targetBase);
                $steps[] = 'Bootstrap paket/servis önbellekleri yenilendi.';

                try {
                    Artisan::call('package:discover', ['--ansi' => false]);
                    $steps[] = 'Yeni Composer paketleri kaydedildi (package:discover).';
                } catch (Throwable $e) {
                    Log::warning('Güncelleme sonrası package:discover uyarısı.', ['error' => $e->getMessage()]);
                }

                $migrationOutput = $this->runMigrationsOnly();
                $steps[] = 'Veritabanı migration işlemleri çalıştırıldı (migrate --force).';

                $cleared = $this->clearAllCaches();
                $steps[] = 'Önbellekler temizlendi: '.implode(', ', $cleared).'.';
            }

            Cache::forget(self::CACHE_KEY_LATEST);

            return [
                'from_version' => $fromVersion,
                'to_version' => $release['latest_version'],
                'tag_name' => $release['tag_name'],
                'vendor_updated' => $vendorUpdated,
                'checksum_verified' => $checksumVerified,
                'files_copied' => $filesCopied,
                'steps' => $steps,
                'migration_output' => $migrationOutput,
            ];
        } finally {
            if (File::exists($zipPath)) {
                File::delete($zipPath);
            }
            if (File::isDirectory($stagingDir)) {
                File::deleteDirectory($stagingDir);
            }
            $lock->release();
        }
    }

    public function runMigrationsOnly(): string
    {
        Artisan::call('migrate', ['--force' => true]);

        return trim(Artisan::output());
    }

    /**
     * @return list<string>
     */
    public function clearAllCaches(): array
    {
        $cleared = [];

        foreach (['config:clear', 'route:clear', 'view:clear', 'event:clear', 'cache:clear'] as $command) {
            try {
                Artisan::call($command);
                $cleared[] = $command;
            } catch (Throwable) {
            }
        }

        if (function_exists('opcache_reset')) {
            @opcache_reset();
            $cleared[] = 'opcache';
        }

        return $cleared;
    }

    public function extractAndValidateZip(string $zipPath, string $stagingDir): string
    {
        $zip = new ZipArchive;
        $opened = $zip->open($zipPath);

        if ($opened !== true) {
            throw new RuntimeException("İndirilen ZIP paketi açılamadı (hata kodu: {$opened}).");
        }

        try {
            if ($zip->numFiles < 1) {
                throw new RuntimeException('ZIP paketi boş.');
            }

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                if (! is_string($entryName) || $entryName === '') {
                    continue;
                }

                $normalized = str_replace('\\', '/', $entryName);

                if (
                    str_contains($normalized, "\0")
                    || str_starts_with($normalized, '/')
                    || preg_match('/^[A-Za-z]:/', $normalized)
                    || preg_match('#(^|/)\.\.(/|$)#', $normalized)
                ) {
                    throw new RuntimeException("Güvenlik ihlali: ZIP içinde geçersiz dosya yolu tespit edildi ({$entryName}).");
                }

                $opsys = 0;
                $attr = 0;
                if ($zip->getExternalAttributesIndex($i, $opsys, $attr) && $opsys === ZipArchive::OPSYS_UNIX) {
                    $unixMode = ($attr >> 16) & 0170000;
                    if ($unixMode === 0120000) {
                        throw new RuntimeException("Güvenlik ihlali: ZIP içindeki sembolik bağlantılara izin verilmez ({$entryName}).");
                    }
                }
            }

            if (! $zip->extractTo($stagingDir)) {
                throw new RuntimeException('ZIP paketi geçici dizine açılamadı.');
            }
        } finally {
            $zip->close();
        }

        $root = $this->detectExtractedRoot($stagingDir);

        foreach (['artisan', 'composer.json', 'app', 'config'] as $requiredItem) {
            if (! File::exists($root.DIRECTORY_SEPARATOR.$requiredItem)) {
                throw new RuntimeException("Geçersiz güncelleme paketi: '{$requiredItem}' bulunamadı.");
            }
        }

        return $root;
    }

    private function detectExtractedRoot(string $stagingDir): string
    {
        if (File::exists($stagingDir.DIRECTORY_SEPARATOR.'artisan')) {
            return $stagingDir;
        }

        $entries = array_values(array_filter(
            scandir($stagingDir) ?: [],
            static fn (string $name): bool => ! in_array($name, ['.', '..'], true),
        ));

        if (count($entries) === 1) {
            $candidate = $stagingDir.DIRECTORY_SEPARATOR.$entries[0];
            if (is_dir($candidate) && File::exists($candidate.DIRECTORY_SEPARATOR.'artisan')) {
                return $candidate;
            }
        }

        return $stagingDir;
    }

    private function swapVendorDirectory(string $stagedVendor, string $targetBase): void
    {
        $targetVendor = $targetBase.DIRECTORY_SEPARATOR.'vendor';
        $tmpVendor = $targetBase.DIRECTORY_SEPARATOR.'vendor_update_tmp_'.bin2hex(random_bytes(4));
        $oldVendor = $targetBase.DIRECTORY_SEPARATOR.'vendor_old_backup_'.bin2hex(random_bytes(4));

        if (! @rename($stagedVendor, $tmpVendor)) {
            if (! File::copyDirectory($stagedVendor, $tmpVendor)) {
                throw new RuntimeException('Yeni vendor/ klasörü hazırlanamadı.');
            }
        }

        $movedOld = false;

        try {
            if (File::isDirectory($targetVendor)) {
                if (! @rename($targetVendor, $oldVendor)) {
                    throw new RuntimeException('Mevcut vendor/ klasörü geçici olarak taşınamadı.');
                }
                $movedOld = true;
            }

            if (! @rename($tmpVendor, $targetVendor)) {
                throw new RuntimeException('Yeni vendor/ klasörü etkinleştirilemedi.');
            }
        } catch (Throwable $e) {
            if ($movedOld && File::isDirectory($oldVendor) && ! File::isDirectory($targetVendor)) {
                @rename($oldVendor, $targetVendor);
            }
            if (File::isDirectory($tmpVendor)) {
                File::deleteDirectory($tmpVendor);
            }

            throw $e;
        }

        if ($movedOld && File::isDirectory($oldVendor)) {
            File::deleteDirectory($oldVendor);
        }
    }

    private function syncApplicationFiles(string $sourceRoot, string $targetBase): int
    {
        $copiedCount = 0;
        $sourceRootNorm = rtrim(str_replace('\\', '/', $sourceRoot), '/');

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($sourceRoot, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST,
        );

        /** @var SplFileInfo $item */
        foreach ($iterator as $item) {
            $fullPath = str_replace('\\', '/', $item->getPathname());
            $relative = ltrim(substr($fullPath, strlen($sourceRootNorm)), '/');

            if ($relative === '' || $this->isProtectedRelativePath($relative)) {
                continue;
            }

            $destination = $targetBase.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);

            if ($item->isDir()) {
                File::ensureDirectoryExists($destination);

                continue;
            }

            File::ensureDirectoryExists(dirname($destination));

            if (! @copy($item->getPathname(), $destination)) {
                throw new RuntimeException("Dosya kopyalanamadı: {$relative}");
            }

            $copiedCount++;
        }

        return $copiedCount;
    }

    private function isProtectedRelativePath(string $relativePath): bool
    {
        $normalized = ltrim(str_replace('\\', '/', $relativePath), '/');
        $firstSegment = explode('/', $normalized)[0] ?? '';

        if ($firstSegment === 'vendor') {
            return true;
        }

        if (str_starts_with($normalized, '.env') || str_starts_with($normalized, '.phpunit')) {
            return true;
        }

        if (str_starts_with($normalized, 'database/') && preg_match('/\.(sqlite|sqlite3|db)$/i', $normalized)) {
            return true;
        }

        $protected = config('updater.protected_paths', [
            '.env',
            '.git',
            '.github',
            'storage',
            'public/storage',
            'public/app-ads.txt',
        ]);

        foreach ($protected as $path) {
            $clean = trim(str_replace('\\', '/', (string) $path), '/');
            if ($clean === '') {
                continue;
            }

            if ($normalized === $clean || str_starts_with($normalized, $clean.'/')) {
                return true;
            }
        }

        return false;
    }

    private function backupMetadataFiles(string $targetBase, string $backupDir): void
    {
        foreach (['version.json', 'composer.json', 'composer.lock'] as $file) {
            $source = $targetBase.DIRECTORY_SEPARATOR.$file;
            if (File::exists($source)) {
                File::copy($source, $backupDir.DIRECTORY_SEPARATOR.$file);
            }
        }
    }

    private function stampVersionFile(string $targetBase, string $version, ?string $publishedAt): void
    {
        $payload = [
            'version' => self::normalizeVersion($version),
            'released_at' => $publishedAt ? substr($publishedAt, 0, 10) : now()->toDateString(),
            'updated_at' => now()->toIso8601String(),
        ];

        File::put(
            $targetBase.DIRECTORY_SEPARATOR.'version.json',
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE).PHP_EOL,
        );
    }

    private function clearBootstrapCaches(string $targetBase): void
    {
        $cacheDir = $targetBase.DIRECTORY_SEPARATOR.'bootstrap'.DIRECTORY_SEPARATOR.'cache';
        if (! File::isDirectory($cacheDir)) {
            return;
        }

        foreach (glob($cacheDir.DIRECTORY_SEPARATOR.'*.php') ?: [] as $cachedPhp) {
            @unlink($cachedPhp);
        }
    }

    private function downloadFile(string $url, string $destination, string $acceptHeader): void
    {
        $headers = [
            'User-Agent' => 'Alaz-Self-Updater/1.0',
            'X-GitHub-Api-Version' => '2022-11-28',
            'Accept' => $acceptHeader,
        ];

        if ($token = $this->resolveGithubToken()) {
            $headers['Authorization'] = "Bearer {$token}";
        }

        $response = Http::withHeaders($headers)
            ->withOptions(['sink' => $destination])
            ->timeout(240)
            ->get($url);

        if ($response->failed() || ! File::exists($destination) || filesize($destination) === 0) {
            throw new RuntimeException("Güncelleme paketi GitHub üzerinden indirilemedi: HTTP {$response->status()}");
        }
    }

    private function downloadChecksum(string $url): string
    {
        $headers = [
            'User-Agent' => 'Alaz-Self-Updater/1.0',
            'X-GitHub-Api-Version' => '2022-11-28',
            'Accept' => 'application/octet-stream',
        ];

        if ($token = $this->resolveGithubToken()) {
            $headers['Authorization'] = "Bearer {$token}";
        }

        $response = Http::withHeaders($headers)->timeout(30)->get($url);
        if ($response->failed()) {
            throw new RuntimeException("SHA-256 doğrulama dosyası indirilemedi: HTTP {$response->status()}");
        }

        $body = trim($response->body());
        if (! preg_match('/\b([a-fA-F0-9]{64})\b/', $body, $matches)) {
            throw new RuntimeException('SHA-256 doğrulama dosyası geçerli biçimde değil.');
        }

        return strtolower($matches[1]);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function parseReleasePayload(array $payload): array
    {
        $tagName = (string) ($payload['tag_name'] ?? '');
        $version = self::normalizeVersion($tagName);
        $assetPattern = trim((string) config('updater.asset_pattern', 'alaz-web-*-update.zip'));
        $checksumPattern = trim((string) config('updater.checksum_pattern', 'alaz-web-*-update.zip.sha256'));

        $includesVendor = false;
        $downloadType = 'zipball';
        $downloadUrl = (string) ($payload['zipball_url'] ?? '');
        $checksumUrl = null;
        $fileName = "alaz-web-{$tagName}.zip";
        $fileSize = null;

        if (! empty($payload['assets']) && is_array($payload['assets'])) {
            foreach ($payload['assets'] as $asset) {
                $assetName = (string) ($asset['name'] ?? '');
                if ($assetName === '') {
                    continue;
                }

                if ($checksumPattern !== '' && fnmatch($checksumPattern, $assetName)) {
                    $checksumUrl = (string) ($asset['url'] ?? $asset['browser_download_url'] ?? '');

                    continue;
                }

                if ($assetPattern !== '' && fnmatch($assetPattern, $assetName) && ! str_ends_with($assetName, '.sha256')) {
                    $includesVendor = true;
                    $downloadType = 'asset';
                    $downloadUrl = (string) ($asset['url'] ?? $asset['browser_download_url'] ?? $downloadUrl);
                    $fileName = $assetName;
                    $fileSize = isset($asset['size']) ? (int) $asset['size'] : null;
                }
            }
        }

        if (! $includesVendor && ! config('updater.allow_zipball_fallback', true)) {
            throw new RuntimeException("Release ({$tagName}) içinde '{$assetPattern}' desenine uyan tam dağıtım paketi (vendor dahil) bulunamadı.");
        }

        if ($downloadUrl === '') {
            throw new RuntimeException("GitHub release için indirme adresi bulunamadı ({$tagName}).");
        }

        return [
            'tag_name' => $tagName,
            'version' => $version,
            'name' => (string) ($payload['name'] ?? $tagName),
            'body' => (string) ($payload['body'] ?? ''),
            'published_at' => $payload['published_at'] ?? null,
            'html_url' => is_string($payload['html_url'] ?? null) ? $payload['html_url'] : null,
            'includes_vendor' => $includesVendor,
            'download_type' => $downloadType,
            'download_url' => $downloadUrl,
            'checksum_url' => $checksumUrl !== '' ? $checksumUrl : null,
            'file_name' => $fileName,
            'file_size' => $fileSize,
        ];
    }

    private function githubClient(): PendingRequest
    {
        $client = Http::accept('application/vnd.github+json')
            ->withHeaders([
                'User-Agent' => 'Alaz-Self-Updater/1.0',
                'X-GitHub-Api-Version' => '2022-11-28',
            ])
            ->timeout(20);

        if ($token = $this->resolveGithubToken()) {
            $client = $client->withToken($token);
        }

        return $client;
    }

    private function resolveGithubToken(): ?string
    {
        $token = config('updater.github_token');

        return is_string($token) && trim($token) !== '' ? trim($token) : null;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function assertValidRepository(): array
    {
        $owner = trim((string) config('updater.github_owner', ''));
        $repo = trim((string) config('updater.github_repo', ''));

        if (
            ! preg_match('/^[A-Za-z0-9][A-Za-z0-9_.-]*$/', $owner)
            || ! preg_match('/^[A-Za-z0-9][A-Za-z0-9_.-]*$/', $repo)
            || str_contains($owner, '..')
            || str_contains($repo, '..')
        ) {
            throw new RuntimeException('Geçersiz GitHub depo ayarı (UPDATER_GITHUB_OWNER / UPDATER_GITHUB_REPO).');
        }

        return [$owner, $repo];
    }

    private function assertAllowedDownloadUrl(string $url): void
    {
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if ($scheme !== 'https' || ! in_array($host, self::ALLOWED_DOWNLOAD_HOSTS, true)) {
            throw new RuntimeException("Güvenlik ihlali: İzin verilmeyen indirme adresi ({$host}).");
        }
    }
}
