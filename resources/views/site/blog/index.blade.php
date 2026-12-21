@extends('layouts.site')

@section('title', ($activeCategory ? $activeCategory->name.' — ' : '').'Blog | '.($siteSettings['meta_title_suffix'] ?? 'Alaz Development'))
@section('meta_description', 'Alaz Development blog yazıları, mobil uygulama duyuruları, klinik ve petshop dijital dönüşüm rehberleri.')

@section('content')
    <section class="page-intro">
        <div class="wrap">
            <h1>{{ $activeCategory ? $activeCategory->name : 'Blog & Duyurular' }}</h1>
            <p>{{ $activeCategory && $activeCategory->description ? $activeCategory->description : 'Uygulamalarımızdan haberler, ürün güncellemeleri ve faydalı rehberler.' }}</p>
        </div>
    </section>

    <section class="blog-section">
        <div class="wrap">
            @if ($categories->isNotEmpty())
                <nav class="blog-cats" aria-label="Blog kategorileri">
                    <a class="blog-cat-pill {{ $activeCategory === null ? 'is-active' : '' }}" href="{{ url('/blog') }}">Tümü</a>
                    @foreach ($categories as $cat)
                        <a class="blog-cat-pill {{ $activeCategory?->id === $cat->id ? 'is-active' : '' }}" href="{{ url('/blog?kategori='.$cat->slug) }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @if ($posts->isEmpty())
                <div class="alaz-form-card" style="text-align:center; padding:3rem 1.5rem;">
                    <h3>Henüz yayınlanmış blog yazısı bulunmuyor.</h3>
                    <p style="margin-top:.5rem; color:var(--soluk);">Çok yakında yeni içerikler ve ürün duyurularıyla buradayız.</p>
                </div>
            @else
                <div class="blog-grid">
                    @foreach ($posts as $post)
                        <article class="blog-card">
                            @if ($post->featured_image_url)
                                <a href="{{ url('/blog/'.$post->slug) }}" class="blog-card-thumb">
                                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->featured_image_alt ?: $post->title }}" loading="lazy">
                                </a>
                            @endif
                            <div class="blog-card-body">
                                <div class="blog-card-meta">
                                    @if ($post->category)
                                        <span class="blog-card-cat">{{ $post->category->name }}</span>
                                    @endif
                                    <span>{{ optional($post->published_at)->format('d.m.Y') }}</span>
                                    <span>{{ $post->reading_time }} dk okuma</span>
                                </div>
                                <h3><a href="{{ url('/blog/'.$post->slug) }}">{{ $post->title }}</a></h3>
                                @if ($post->excerpt)
                                    <p>{{ $post->excerpt }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div style="margin-top:2.5rem; display:flex; justify-content:center; gap:.75rem;">
                        @if ($posts->previousPageUrl())
                            <a class="btn btn-line" href="{{ $posts->previousPageUrl() }}">← Önceki</a>
                        @endif
                        @if ($posts->nextPageUrl())
                            <a class="btn btn-ink" href="{{ $posts->nextPageUrl() }}">Sonraki →</a>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
