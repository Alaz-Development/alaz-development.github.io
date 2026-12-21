@extends('layouts.site')

@section('title', 'Uygulamalar | '.($siteSettings['meta_title_suffix'] ?? 'Alaz Development'))
@section('meta_description', 'Alaz Development tarafından geliştirilen, test aşamasındaki ve mağazalarda yayında olan mobil uygulamalar.')

@push('json_ld')
@php
    $appSchemas = $apps->map(fn ($app) => [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $app->name,
        'description' => $app->tagline,
        'operatingSystem' => $app->computed_platform_label ?: 'Android, iOS',
        'applicationCategory' => 'MobileApplication',
        'publisher' => [
            '@type' => 'Organization',
            'name' => $siteSettings['site_name'] ?? 'Alaz Development',
        ],
    ])->values()->all();
@endphp
@if (! empty($appSchemas))
    <script type="application/ld+json">{!! json_encode($appSchemas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
@endpush

@section('content')
    <section class="page-intro">
        <div class="wrap">
            <h1>Uygulamalarımız</h1>
            <p>Geliştirdiğimiz, test ettiğimiz ve mağazalarda yayında olan uygulamalar. Her birinin ilerleme durumuna, gizlilik ve kullanım koşullarına kendi satırından ulaşabilirsiniz.</p>
        </div>
    </section>

    <section class="apps apps-page" aria-label="Uygulama listesi">
        <div class="wrap">
            @foreach ($apps as $app)
                @include('site.partials.app-card', ['app' => $app])
            @endforeach
        </div>
    </section>
@endsection
