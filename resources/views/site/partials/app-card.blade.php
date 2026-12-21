@php
    $activeLinks = $app->activeLinks();
    $progress = max(0, min(100, (int) $app->progress));
    $stage = $app->stage;
@endphp

<article class="app {{ $app->is_featured ? 'app-lead' : '' }}" id="{{ $app->slug }}">
    <div class="app-art">
        <img src="{{ $app->logo_url }}" alt="{{ $app->name }}" width="{{ $app->is_featured ? 160 : 120 }}" height="{{ $app->is_featured ? 160 : 120 }}" loading="lazy">
    </div>
    <div class="app-info">
        <div class="app-head-row">
            <h3>{{ $app->name }}</h3>
            @if ($stage)
                <span class="stage-badge {{ $stage->badgeCssClass() }}">{{ $stage->getLabel() }}</span>
            @endif
            @if ($app->version)
                <span class="app-version-pill">v{{ $app->version }}</span>
            @endif
        </div>
        <p>{{ $app->tagline }}</p>
        @if ($app->computed_platform_label)
            <p class="app-meta">{{ $app->computed_platform_label }}</p>
        @endif

        <div class="app-progress-wrap" aria-label="Geliştirme ilerlemesi: %{{ $progress }}">
            <div class="app-progress-meta">
                <span>{{ $progress >= 100 ? 'Tamamlandı' : 'Geliştirme ilerlemesi' }}</span>
                <span>%{{ $progress }}</span>
            </div>
            <div class="app-progress-track">
                <div class="app-progress-fill {{ $progress >= 100 ? 'is-complete' : '' }}" style="width: {{ $progress }}%"></div>
            </div>
        </div>

        @if (filled($app->changelog))
            <details class="app-changelog">
                <summary>Sürüm notları</summary>
                <p>{{ $app->changelog }}</p>
            </details>
        @endif
    </div>
    <div class="app-actions">
        @if (! empty($activeLinks))
            <div class="stores">
                @foreach ($activeLinks as $link)
                    <a class="store" href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer">
                        @if (($link['type'] ?? '') === 'google_play')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 3.5v17l9.2-8.5z" fill="currentColor" opacity=".55"/><path d="M4 3.5l12.3 6.6-3.1 1.9zM4 20.5l9.2-8.5 3.1 1.9z" fill="currentColor"/><path d="M16.3 10.1l3.4 1.9-3.4 1.9-3.1-1.9z" fill="currentColor" opacity=".8"/></svg>
                        @elseif (($link['type'] ?? '') === 'app_store')
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16.4 12.6c0-2.3 1.9-3.4 2-3.5-1.1-1.6-2.8-1.8-3.4-1.8-1.4-.1-2.8.9-3.5.9s-1.8-.9-3-.8c-1.6 0-3 .9-3.8 2.3-1.6 2.8-.4 7 1.2 9.3.8 1.1 1.7 2.4 2.9 2.3 1.2 0 1.6-.7 3-.7s1.8.7 3 .7c1.3 0 2.1-1.1 2.8-2.3.9-1.3 1.3-2.6 1.3-2.6s-2.5-1-2.5-3.8zM14.1 5.8c.6-.8 1.1-1.8 1-2.9-.9 0-2 .6-2.7 1.4-.6.7-1.1 1.8-1 2.8 1 .1 2-.5 2.7-1.3z" fill="currentColor"/></svg>
                        @else
                            <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        @endif
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>
        @endif
        @if ($app->privacy_page_slug || $app->terms_page_slug)
            <p class="legal">
                @if ($app->privacy_page_slug)
                    <a href="{{ url('/'.$app->privacy_page_slug) }}">Gizlilik</a>
                @endif
                @if ($app->terms_page_slug)
                    <a href="{{ url('/'.$app->terms_page_slug) }}">Kullanım koşulları</a>
                @endif
            </p>
        @endif
    </div>
</article>
