<?php

namespace App\Filament\Pages;

use App\Services\SelfUpdateService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Throwable;
use UnitEnum;

class SystemUpdate extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-down-tray';

    protected static string|UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Sistem Güncelleme';

    protected static ?string $title = 'Sistem Güncelleme';

    protected static ?string $slug = 'system-update';

    protected string $view = 'filament.pages.system-update';

    public string $currentVersion = '1.0.0';

    public string $repository = '';

    /** @var array<string, mixed>|null */
    public ?array $releaseInfo = null;

    public ?string $checkError = null;

    /** @var array<string, mixed> */
    public array $environment = [];

    /** @var array<int, string> */
    public array $actionLogs = [];

    public static function getNavigationBadge(): ?string
    {
        return app(SelfUpdateService::class)->hasCachedUpdate() ? 'Yeni' : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public function mount(SelfUpdateService $updater): void
    {
        $this->currentVersion = $updater->currentVersion();
        $this->repository = $updater->repositoryName();
        $this->environment = $updater->checkEnvironment();
        $this->loadReleaseInfo($updater, forceRefresh: false);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('check_updates')
                ->label('Güncellemeleri Kontrol Et')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (SelfUpdateService $updater): void {
                    $this->loadReleaseInfo($updater, forceRefresh: true);

                    if ($this->checkError !== null) {
                        Notification::make()
                            ->title('Güncelleme Kontrolü Başarısız')
                            ->body($this->checkError)
                            ->danger()
                            ->send();

                        return;
                    }

                    if (! empty($this->releaseInfo['has_update'])) {
                        Notification::make()
                            ->title("Yeni Sürüm Mevcut: v{$this->releaseInfo['latest_version']}")
                            ->body($this->releaseInfo['includes_vendor']
                                ? 'Tam dağıtım paketi (vendor dahil) indirilmeye hazır.'
                                : 'Yalnızca kaynak kod paketi mevcut (vendor hariç).')
                            ->warning()
                            ->send();
                    } else {
                        Notification::make()
                            ->title('Sistem Güncel')
                            ->body("Zaten en son sürümü (v{$this->currentVersion}) kullanıyorsunuz.")
                            ->success()
                            ->send();
                    }
                }),

            Action::make('apply_update')
                ->label('Güncellemeyi İndir ve Kur')
                ->icon('heroicon-o-cloud-arrow-down')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Sistem Güncellemesini Başlat')
                ->modalDescription(function (): string {
                    $target = $this->releaseInfo['tag_name'] ?? 'son sürüm';
                    $vendorNote = ! empty($this->releaseInfo['includes_vendor'])
                        ? 'Paket vendor/ klasörünü de içeriyor; bağımlılıklar atomik olarak güncellenecek.'
                        : 'Uyarı: Bu sürümde hazır vendor/ paketi yok, yalnızca uygulama kodları güncellenecek.';

                    return "GitHub üzerinden {$target} indirilecek, .env, storage ve app-ads.txt korunarak dosyalar güncellenecek ve veritabanı migration işlemleri otomatik çalıştırılacak. {$vendorNote}";
                })
                ->modalSubmitActionLabel('Evet, Güncelle')
                ->disabled(fn (): bool => empty($this->environment['ready']) || $this->releaseInfo === null)
                ->action(function (SelfUpdateService $updater): void {
                    try {
                        $result = $updater->applyUpdate();
                        $this->currentVersion = $updater->currentVersion();
                        $this->actionLogs = $result['steps'];
                        if ($result['migration_output'] !== '') {
                            $this->actionLogs[] = 'Migration çıktısı: '.$result['migration_output'];
                        }
                        $this->loadReleaseInfo($updater, forceRefresh: false);

                        Notification::make()
                            ->title("Güncelleme Tamamlandı (v{$result['to_version']})")
                            ->body($result['vendor_updated']
                                ? 'Uygulama dosyaları, vendor/ paketleri ve veritabanı başarıyla güncellendi.'
                                : 'Uygulama dosyaları ve veritabanı başarıyla güncellendi.')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        $this->actionLogs = ['Hata: '.$e->getMessage()];

                        Notification::make()
                            ->title('Güncelleme Başarısız Oldu')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            ActionGroup::make([
                Action::make('run_migrations')
                    ->label('Migration Çalıştır')
                    ->icon('heroicon-o-circle-stack')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function (SelfUpdateService $updater): void {
                        try {
                            $output = $updater->runMigrationsOnly();
                            $this->actionLogs = ['Migration çalıştırıldı: '.($output !== '' ? $output : 'Bekleyen migration yok.')];

                            Notification::make()
                                ->title('Migration Tamamlandı')
                                ->body($output !== '' ? $output : 'Tüm tablolar güncel.')
                                ->success()
                                ->send();
                        } catch (Throwable $e) {
                            Notification::make()
                                ->title('Migration Hatası')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('clear_caches')
                    ->label('Önbellekleri Temizle')
                    ->icon('heroicon-o-trash')
                    ->color('warning')
                    ->action(function (SelfUpdateService $updater): void {
                        $cleared = $updater->clearAllCaches();
                        $this->actionLogs = ['Temizlenen önbellekler: '.implode(', ', $cleared)];

                        Notification::make()
                            ->title('Önbellekler Temizlendi')
                            ->body(implode(', ', $cleared))
                            ->success()
                            ->send();
                    }),
            ])
                ->label('Bakım Araçları')
                ->icon('heroicon-o-wrench-screwdriver')
                ->color('gray')
                ->button(),
        ];
    }

    private function loadReleaseInfo(SelfUpdateService $updater, bool $forceRefresh): void
    {
        $this->checkError = null;

        try {
            $this->releaseInfo = $updater->checkForUpdate(forceRefresh: $forceRefresh);
        } catch (Throwable $e) {
            $this->releaseInfo = null;
            $this->checkError = $e->getMessage();
        }
    }
}
