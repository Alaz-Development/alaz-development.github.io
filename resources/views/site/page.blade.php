@extends('layouts.site')

@section('title', $page->meta_title ?: ($page->title.' | '.($siteSettings['meta_title_suffix'] ?? 'Alaz Development')))
@section('meta_description', $page->meta_description ?: ($page->subtitle ?: \Illuminate\Support\Str::limit(strip_tags((string) $page->content), 155)))
@if ($page->og_image)
    @section('og_image', \Illuminate\Support\Facades\Storage::disk('public')->url($page->og_image))
@endif

@push('json_ld')
    @if (filled($page->json_ld))
        <script type="application/ld+json">{!! $page->json_ld !!}</script>
    @endif
@endpush

@section('content')
    <section class="page-intro">
        <div class="wrap">
            <h1>{{ $page->title }}</h1>
            @if ($page->subtitle)
                <p>{{ $page->subtitle }}</p>
            @endif
            @if ($page->last_updated_label)
                <p class="meta">Son Güncelleme Tarihi: {{ $page->last_updated_label }}</p>
            @endif
        </div>
    </section>

    <div class="wrap">
        <article class="prose">
            {!! $page->content !!}
        </article>
    </div>
@endsection
