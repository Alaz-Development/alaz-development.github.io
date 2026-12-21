@extends('layouts.site')

@section('title', $post->meta_title ?: ($post->title.' | '.($siteSettings['meta_title_suffix'] ?? 'Alaz Development')))
@section('meta_description', $post->meta_description ?: ($post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $post->content), 155)))
@section('og_type', 'article')
@if ($post->og_image)
    @section('og_image', \Illuminate\Support\Facades\Storage::disk('public')->url($post->og_image))
@elseif ($post->featured_image_url)
    @section('og_image', $post->featured_image_url)
@endif

@push('json_ld')
@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post->title,
        'description' => $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $post->content), 155),
        'datePublished' => optional($post->published_at)->toIso8601String(),
        'dateModified' => optional($post->updated_at)->toIso8601String(),
        'author' => [
            '@type' => 'Organization',
            'name' => $siteSettings['site_name'] ?? 'Alaz Development',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => $siteSettings['site_name'] ?? 'Alaz Development',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('assets/img/logo.png'),
            ],
        ],
    ];
    if ($post->featured_image_url) {
        $articleSchema['image'] = [$post->featured_image_url];
    }
@endphp
<script type="application/ld+json">{!! filled($post->json_ld) ? $post->json_ld : json_encode($articleSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
    <section class="page-intro">
        <div class="wrap">
            <p class="meta" style="margin-bottom:.6rem;">
                @if ($post->category)
                    <a href="{{ url('/blog?kategori='.$post->category->slug) }}" style="color:var(--alaz); font-weight:700; text-decoration:none;">{{ $post->category->name }}</a>
                    ·
                @endif
                {{ optional($post->published_at)->format('d.m.Y') }} · {{ $post->reading_time }} dk okuma
            </p>
            <h1>{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p>{{ $post->excerpt }}</p>
            @endif
        </div>
    </section>

    <div class="wrap" style="padding-bottom:4rem;">
        @if ($post->featured_image_url)
            <div class="blog-cover">
                <img src="{{ $post->featured_image_url }}" alt="{{ $post->featured_image_alt ?: $post->title }}">
            </div>
        @endif

        <article class="prose">
            {!! $post->content !!}

            @if (! empty($post->tags))
                <div class="blog-tags">
                    @foreach ($post->tags as $tag)
                        <span class="blog-tag">#{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </article>

        @if ($relatedPosts->isNotEmpty())
            <section style="margin-top:4rem; padding-top:2.5rem; border-top:1px solid var(--cizgi);">
                <h2 style="margin-bottom:1.5rem;">Benzer Yazılar</h2>
                <div class="blog-grid">
                    @foreach ($relatedPosts as $rel)
                        <article class="blog-card">
                            @if ($rel->featured_image_url)
                                <a href="{{ url('/blog/'.$rel->slug) }}" class="blog-card-thumb">
                                    <img src="{{ $rel->featured_image_url }}" alt="{{ $rel->featured_image_alt ?: $rel->title }}" loading="lazy">
                                </a>
                            @endif
                            <div class="blog-card-body">
                                <div class="blog-card-meta">
                                    <span>{{ optional($rel->published_at)->format('d.m.Y') }}</span>
                                    <span>{{ $rel->reading_time }} dk okuma</span>
                                </div>
                                <h3><a href="{{ url('/blog/'.$rel->slug) }}">{{ $rel->title }}</a></h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
