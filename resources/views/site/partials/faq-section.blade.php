@if ($faqs->isNotEmpty())
    <section id="sss" class="ps-section" aria-labelledby="sss-baslik">
        <div class="wrap">
            <div class="section-head">
                <h2 id="sss-baslik">Sıkça sorulan sorular</h2>
                <p>Karar vermeden önce en çok merak edilen noktalar.</p>
            </div>

            <div class="faq-list">
                @foreach ($faqs as $faq)
                    <details class="faq-item">
                        <summary>{{ $faq->question }}</summary>
                        <p>{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    @php
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f->question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $f->answer,
                ],
            ])->values()->all(),
        ];
    @endphp
    @push('json_ld')
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @endpush
@endif
