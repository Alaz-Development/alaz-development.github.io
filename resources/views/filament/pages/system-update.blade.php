<x-filament-panels::page>
    @php
        $hasUpdate = ! empty($releaseInfo['has_update']);
        $isEnvReady = ! empty($environment['ready']);
        $canApplyUpdate = $isEnvReady && $releaseInfo !== null;
        $checks = $environment['checks'] ?? [];
        $passedCount = collect($checks)->where('passed', true)->count();
        $totalChecks = count($checks);
        $publishedFormatted = ! empty($releaseInfo['published_at'])
            ? \Carbon\Carbon::parse($releaseInfo['published_at'])->format('d.m.Y H:i')
            : null;
        $fileSizeMb = ! empty($releaseInfo['file_size'])
            ? number_format($releaseInfo['file_size'] / 1024 / 1024, 2).' MB'
            : null;
    @endphp

    <div style="display:flex; flex-direction:column; gap:20px;">
        <div style="padding:20px 24px; border-radius:16px; border:1px solid rgba(148,163,184,0.25); background:var(--fi-body-bg, #fff); display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;">
            <div>
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    @if ($checkError)
                        <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:700; background:#fef2f2; color:#b91c1c;">Kontrol Başarısız</span>
                    @elseif ($hasUpdate)
                        <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:700; background:#fffbeb; color:#b45309;">Güncelleme Mevcut</span>
                    @else
                        <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:700; background:#ecfdf5; color:#047857;">Sistem Güncel</span>
                    @endif
                    <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:600; background:#f1f5f9; color:#334155;">PHP {{ $environment['php_version'] ?? PHP_VERSION }}</span>
                    @if ($releaseInfo)
                        <span style="padding:3px 10px; border-radius:999px; font-size:12px; font-weight:600; background:#f1f5f9; color:#334155;">Etiket: {{ $releaseInfo['tag_name'] }}</span>
                    @endif
                </div>
                <div style="font-size:26px; font-weight:800; margin-top:8px; font-family:monospace;">
                    v{{ $currentVersion }}
                    @if ($releaseInfo && $hasUpdate)
                        <span style="color:#64748b;">→</span> <span style="color:#ea580c;">v{{ $releaseInfo['latest_version'] }}</span>
                    @endif
                </div>
                <div style="font-size:13px; color:#64748b; margin-top:6px;">
                    Kaynak Depo: <code>{{ $repository }}</code>
                    @if ($publishedFormatted) · Yayın: {{ $publishedFormatted }} @endif
                    @if (! empty($releaseInfo['html_url']))
                        · <a href="{{ $releaseInfo['html_url'] }}" target="_blank" rel="noopener noreferrer" style="color:#ea580c; font-weight:600;">GitHub'da Görüntüle ↗</a>
                    @endif
                </div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <x-filament::button color="gray" wire:click="mountAction('check_updates')">
                    Yeniden Kontrol Et
                </x-filament::button>
                @if ($hasUpdate)
                    <x-filament::button color="primary" wire:click="mountAction('apply_update')" :disabled="! $canApplyUpdate">
                        v{{ $releaseInfo['latest_version'] }} Sürümünü Kur
                    </x-filament::button>
                @endif
            </div>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:20px;">
            <div style="padding:20px; border-radius:16px; border:1px solid rgba(148,163,184,0.25);">
                <h3 style="font-size:15px; font-weight:700; margin:0 0 12px;">Dağıtım Paketi &amp; Sürüm Notları</h3>
                @if ($releaseInfo)
                    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:10px; margin-bottom:14px;">
                        <div style="padding:10px; border-radius:10px; background:rgba(148,163,184,0.08);">
                            <div style="font-size:11px; color:#64748b;">Son Sürüm</div>
                            <div style="font-weight:700; font-family:monospace;">v{{ $releaseInfo['latest_version'] }}</div>
                        </div>
                        <div style="padding:10px; border-radius:10px; background:rgba(148,163,184,0.08);">
                            <div style="font-size:11px; color:#64748b;">Paket Türü</div>
                            <div style="font-weight:700;">{{ $releaseInfo['includes_vendor'] ? 'Tam Paket (vendor)' : 'Kaynak Kod' }}</div>
                        </div>
                        <div style="padding:10px; border-radius:10px; background:rgba(148,163,184,0.08);">
                            <div style="font-size:11px; color:#64748b;">Dosya</div>
                            <div style="font-weight:700; font-size:12px; word-break:break-all;">{{ $releaseInfo['file_name'] }} {{ $fileSizeMb ? "({$fileSizeMb})" : '' }}</div>
                        </div>
                    </div>
                    @if (trim((string) ($releaseInfo['release_notes'] ?? '')) !== '')
                        <pre style="white-space:pre-wrap; font-size:13px; padding:12px; border-radius:10px; background:rgba(148,163,184,0.08); max-height:240px; overflow:auto;">{{ trim((string) $releaseInfo['release_notes']) }}</pre>
                    @endif
                @else
                    <div style="padding:12px; border-radius:10px; background:#fef2f2; color:#991b1b; font-size:13px;">
                        <strong>Sürüm Bilgisi Alınamadı:</strong> {{ $checkError ?? 'Henüz release paketi tespit edilmedi.' }}
                    </div>
                @endif

                @if (! empty($actionLogs))
                    <div style="margin-top:16px; padding:14px; border-radius:12px; background:#0f172a; color:#e2e8f0; font-family:monospace; font-size:12px; line-height:1.6;">
                        @foreach ($actionLogs as $line)
                            <div>{{ str_starts_with($line, 'Hata:') ? '✕' : '✓' }} {{ $line }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div style="padding:20px; border-radius:16px; border:1px solid rgba(148,163,184,0.25);">
                <h3 style="font-size:15px; font-weight:700; margin:0 0 12px;">
                    Ortam &amp; Yazma İzni Kontrolü ({{ $passedCount }}/{{ $totalChecks }})
                </h3>
                <div style="display:flex; flex-direction:column; gap:8px;">
                    @foreach ($checks as $check)
                        <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 12px; border-radius:10px; background:rgba(148,163,184,0.08); font-size:13px;">
                            <div>
                                <div style="font-weight:600;">{{ $check['label'] }}</div>
                                <div style="font-size:11.5px; color:#64748b;">{{ $check['detail'] }}</div>
                            </div>
                            <span style="font-weight:700; color:{{ $check['passed'] ? '#059669' : '#dc2626' }};">
                                {{ $check['passed'] ? '✓ Hazır' : '✕ Eksik' }}
                            </span>
                        </div>
                    @endforeach
                </div>
                <p style="margin-top:12px; font-size:12px; color:#64748b;">
                    Korunan dosyalar: <code>.env</code>, <code>storage/</code>, <code>public/storage</code>, <code>public/app-ads.txt</code> ve SQLite veritabanları güncellemede asla ezilmez.
                </p>
            </div>
        </div>
    </div>
</x-filament-panels::page>
