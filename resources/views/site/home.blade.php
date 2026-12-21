@extends('layouts.site')

@section('title', ($siteSettings['site_name'] ?? 'Alaz Development').' | Mobil Uygulamalar ve Web Paketleri')
@section('meta_description', $siteSettings['default_meta_description'] ?? 'Alaz Development, kendi mobil uygulamalarını ve sektöre özel web çözümlerini geliştiren bağımsız yazılım stüdyosu.')

@push('json_ld')
@php
    $webSiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $siteSettings['site_name'] ?? 'Alaz Development',
        'url' => url('/'),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($webSiteSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
    {{-- HERO --}}
    <section class="hero" aria-labelledby="hero-baslik">
        <div class="wrap hero-grid">
            <div class="hero-copy">
                <h1 id="hero-baslik" class="hero-title" data-reveal>
                    {{ $siteSettings['hero_title'] ?? 'Hayatı biraz kolaylaştıran uygulamalar.' }}
                </h1>
                <p class="hero-lead" data-reveal>
                    {{ $siteSettings['hero_lead'] ?? 'Alaz Development, kendi mobil uygulamalarını tasarlayıp geliştiren bağımsız bir yazılım stüdyosu. Günlük işleri pratikleştiren, içine biraz da eğlence katan ürünler yapıyoruz.' }}
                </p>
                <div class="hero-actions" data-reveal>
                    <a class="btn btn-ink" href="#uygulamalar">Uygulamalarımızı görün</a>
                    <a class="btn btn-line" href="#paketler">Web paketleri</a>
                </div>
            </div>

            <div class="hero-stage" data-stage>
                <div class="halo" aria-hidden="true"></div>
                <div class="sun">
                    <canvas class="embers" aria-hidden="true" data-embers></canvas>
                    <img class="sun-mark" src="{{ asset('assets/img/logo.png') }}" alt="Alaz Development amblemi" width="512" height="512">
                </div>

                @if ($orbitApps->isNotEmpty())
                    @php $orbitCount = max(1, $orbitApps->count()); @endphp
                    <ul class="orbit" aria-label="Uygulamalarımız">
                        @foreach ($orbitApps as $index => $orbitApp)
                            @php $angle = (215 + (int) round(($index * 360) / $orbitCount)) % 360; @endphp
                            <li class="orbit-item" style="--a: {{ $angle }}deg; --n: {{ $index }}">
                                <a href="#{{ $orbitApp->slug }}" class="orbit-link">
                                    <img src="{{ $orbitApp->logo_url }}" alt="{{ $orbitApp->name }}" width="84" height="84">
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    {{-- UYGULAMALAR --}}
    <section id="uygulamalar" class="apps" aria-labelledby="uygulamalar-baslik">
        <div class="wrap">
            <div class="section-head">
                <h2 id="uygulamalar-baslik">Uygulamalarımız</h2>
                <p>Hepsini kendimiz tasarlıyor, geliştiriyor ve güncel tutuyoruz.</p>
            </div>

            @foreach ($apps as $app)
                @include('site.partials.app-card', ['app' => $app])
            @endforeach
        </div>
    </section>

    {{-- HAKKIMIZDA --}}
    <section id="hakkimizda" class="about" aria-labelledby="hakkimizda-baslik">
        <div class="wrap">
            <div class="about-top">
                <p class="dictionary">
                    <dfn>alaz</dfn> <span class="pos">isim</span><br>
                    <span class="def">Alev, yalım.</span>
                </p>
                <h2 id="hakkimizda-baslik" class="about-title">Adımızı alevden aldık. Logomuzda alev ile aslan yelesi aynı çizgide buluşuyor.</h2>
            </div>

            <div class="about-body">
                <p class="about-lead">
                    Bağımsız bir stüdyoyuz. Bir fikri ilk çizimden mağaza sayfasına kadar kendimiz taşıyoruz ve
                    yayından sonra da güncellemeye devam ediyoruz.
                </p>

                <dl class="skills">
                    <div>
                        <dt>Mobil uygulama</dt>
                        <dd>iOS ve Android için hızlı açılan, sade uygulamalar.</dd>
                    </div>
                    <div>
                        <dt>Web uygulama</dt>
                        <dd>Yönetim panelleri ve tarayıcıda çalışan araçlar.</dd>
                    </div>
                    <div>
                        <dt>Arayüz tasarımı</dt>
                        <dd>İlk denemede anlaşılan ekranlar ve tutarlı bir görsel dil.</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- WEB PAKETLERİ --}}
    <section id="paketler" class="petshop" aria-labelledby="paketler-baslik">
        <div class="wrap">
            <div class="sector-head">
                <h2 id="paketler-baslik">Sektörlere özel hazır web paketleri</h2>
                <p>Aylık SaaS kirası olmadan, kendi alan adınız ve yönetim panelinizle anahtar teslim kurulum.</p>
            </div>

            <div class="sector-grid">
                <article class="sector-card">
                    <div class="sector-card-top">
                        <span class="sector-tag">Başlangıç · Profesyonel · Premium</span>
                    </div>
                    <h3>Klinik paketleri</h3>
                    <p>Psikolog, psikolojik danışman, aile danışmanı, diyetisyen ve dil-konuşma terapistleri için 10 hazır temalı web sitesi, randevu takvimi ve danışan portalı.</p>
                    <a class="btn btn-ink" href="{{ url('/klinik-paketleri') }}">Klinik paketlerini inceleyin</a>
                </article>

                <article class="sector-card">
                    <div class="sector-card-top">
                        <span class="sector-tag">Vitrin &amp; CMS Paketi</span>
                    </div>
                    <h3>Petshop paketleri</h3>
                    <p>Petshop işletmeleri için 10 günde anahtar teslim vitrin sitesi veya 5 hazır temalı, yönetim panelli Petshop CMS sistemi.</p>
                    <a class="btn btn-ink" href="{{ url('/petshop-paketleri') }}">Petshop paketlerini inceleyin</a>
                </article>
            </div>
        </div>
    </section>

    {{-- SON BLOG YAZILARI --}}
    @if ($latestPosts->isNotEmpty())
        <section class="blog-section" aria-labelledby="blog-baslik">
            <div class="wrap">
                <div class="section-head" style="display:flex; justify-content:space-between; align-items:end; flex-wrap:wrap; gap:1rem;">
                    <div>
                        <h2 id="blog-baslik">Blog &amp; Duyurular</h2>
                        <p>Ürünlerimiz, güncellemelerimiz ve dijital rehberlerimiz.</p>
                    </div>
                    <a class="btn btn-line" href="{{ url('/blog') }}">Tüm yazılar</a>
                </div>

                <div class="blog-grid">
                    @foreach ($latestPosts as $post)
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
            </div>
        </section>
    @endif

    {{-- İLETİŞİM --}}
    @php $contactEmail = $siteSettings['contact_email'] ?? 'info@alazdevelopment.com'; @endphp
    <section id="iletisim" class="contact" aria-labelledby="iletisim-baslik">
        <div class="wrap contact-grid">
            <div>
                <h2 id="iletisim-baslik">Bize yazın</h2>
                <p style="margin-top:.7rem; color:var(--soluk);">
                    Uygulamalarımız, web paketlerimiz veya iş birlikleri için doğrudan formdan mesaj gönderebilir ya da e-posta ile ulaşabilirsiniz.
                </p>

                <div class="mail-box" style="margin-top:1.5rem; align-items:flex-start;">
                    <a class="mail" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    <button class="btn btn-line copy" type="button" data-copy="{{ $contactEmail }}">
                        <span data-copy-label>Adresi kopyala</span>
                    </button>
                </div>

                <div class="contact-meta-list">
                    @if (! empty($siteSettings['contact_phone']))
                        <div>Telefon: <strong>{{ $siteSettings['contact_phone'] }}</strong></div>
                    @endif
                    @if (! empty($siteSettings['contact_address']))
                        <div>Konum: <strong>{{ $siteSettings['contact_address'] }}</strong></div>
                    @endif
                    @if (! empty($siteSettings['working_hours']))
                        <div>Çalışma saatleri: <strong>{{ $siteSettings['working_hours'] }}</strong></div>
                    @endif
                </div>

                @if ($socialLinks->isNotEmpty())
                    <div class="social-row">
                        @foreach ($socialLinks as $social)
                            <a class="social-chip" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer">{{ $social['label'] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="alaz-form-card">
                @if (session('contact_success'))
                    <div class="alaz-alert alaz-alert-success" role="status">
                        {{ session('contact_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alaz-alert alaz-alert-error" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" novalidate>
                    @csrf
                    <input type="hidden" name="type" value="contact">
                    <input type="text" name="website_hp" value="" class="hp-field" tabindex="-1" autocomplete="off">

                    <div class="alaz-form-grid">
                        <div class="alaz-field">
                            <label for="c_name">Ad Soyad *</label>
                            <input id="c_name" name="name" type="text" required value="{{ old('name') }}" placeholder="Adınız Soyadınız">
                        </div>
                        <div class="alaz-field">
                            <label for="c_email">E-posta *</label>
                            <input id="c_email" name="email" type="email" required value="{{ old('email') }}" placeholder="ornek@eposta.com">
                        </div>
                        <div class="alaz-field is-full">
                            <label for="c_subject">Konu</label>
                            <input id="c_subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="Uygulama desteği, öneri veya genel soru">
                        </div>
                        <div class="alaz-field is-full">
                            <label for="c_message">Mesajınız *</label>
                            <textarea id="c_message" name="message" required placeholder="Mesajınızı buraya yazın...">{{ old('message') }}</textarea>
                        </div>
                        <div class="alaz-field is-full">
                            <label class="alaz-checkbox">
                                <input type="checkbox" name="kvkk_accepted" value="1" required @checked(old('kvkk_accepted'))>
                                <span><a href="{{ url('/kvkk') }}" target="_blank" rel="noopener">KVKK Aydınlatma Metni</a>'ni okudum ve iletişim talebim için verilerimin işlenmesini onaylıyorum.</span>
                            </label>
                        </div>
                        <div class="alaz-field is-full">
                            <button type="submit" class="btn btn-ink" style="width:100%;">Mesaj Gönder</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
