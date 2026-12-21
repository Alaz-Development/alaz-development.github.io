@php
    $isKlinik = $quoteType === 'klinik_quote';
    $refScope = $isKlinik ? 'klinik' : 'petshop';
    $defaultRef = strtoupper(trim((string) (request()->query('ref') ?: request()->cookie(\App\Http\Middleware\CaptureReferralCode::COOKIE_NAME, ''))));
@endphp

<section id="teklif-formu" class="quote-section" aria-labelledby="teklif-baslik">
    <div class="wrap quote-shell">
        <div>
            <h2 id="teklif-baslik">{{ $heading }}</h2>
            <p style="margin-top:.75rem; color:var(--soluk);">{{ $subheading }}</p>

            <ul class="quote-benefits">
                <li>Aynı iş günü içinde size özel fiyat ve takvim dönüşü</li>
                <li>Canlı demo ve tema önizleme linki paylaşımı</li>
                <li>Aylık SaaS kirası olmadan anahtar teslim kurulum planı</li>
                <li>Varsa referans kodunuzla ek indirim avantajı</li>
            </ul>

            @if (! empty($siteSettings['contact_email']))
                <div class="contact-meta-list">
                    <div>Doğrudan e-posta: <strong>{{ $siteSettings['contact_email'] }}</strong></div>
                    @if (! empty($siteSettings['working_hours']))
                        <div>Çalışma saatleri: <strong>{{ $siteSettings['working_hours'] }}</strong></div>
                    @endif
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
                    <strong>Lütfen aşağıdaki alanları kontrol edin:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" novalidate>
                @csrf
                <input type="hidden" name="type" value="{{ $quoteType }}">
                <input type="text" name="website_hp" value="" class="hp-field" tabindex="-1" autocomplete="off">

                <div class="alaz-field is-full" style="margin-bottom:1rem;">
                    <label>İlgilendiğiniz Paket</label>
                    <input type="hidden" name="package_name" id="quote_package_input" value="{{ old('package_name', $packages[0] ?? '') }}">
                    <div class="quote-pkg-pills" data-quote-pills>
                        @foreach ($packages as $pkg)
                            <button
                                type="button"
                                class="quote-pkg-pill {{ old('package_name', $packages[0] ?? '') === $pkg ? 'is-selected' : '' }}"
                                data-select-package="{{ $pkg }}"
                            >
                                {{ $pkg }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="alaz-form-grid">
                    <div class="alaz-field">
                        <label for="q_name">Ad Soyad *</label>
                        <input id="q_name" name="name" type="text" required value="{{ old('name') }}" placeholder="Adınız Soyadınız">
                    </div>

                    <div class="alaz-field">
                        <label for="q_company">{{ $isKlinik ? 'Klinik / Ofis Adı' : 'Mağaza / Petshop Adı' }}</label>
                        <input id="q_company" name="company_name" type="text" value="{{ old('company_name') }}" placeholder="{{ $isKlinik ? 'Örn: Denge Psikoloji' : 'Örn: Pati Dünyası Petshop' }}">
                    </div>

                    <div class="alaz-field">
                        <label for="q_email">E-posta Adresi *</label>
                        <input id="q_email" name="email" type="email" required value="{{ old('email') }}" placeholder="ornek@alanadiniz.com">
                    </div>

                    <div class="alaz-field">
                        <label for="q_phone">Telefon (Opsiyonel)</label>
                        <input id="q_phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="05XX XXX XX XX">
                    </div>

                    @if ($isKlinik)
                        <div class="alaz-field">
                            <label for="q_profession">Uzmanlık Alanı</label>
                            <select id="q_profession" name="profession">
                                <option value="">Seçiniz</option>
                                @foreach (['Psikolog / Klinik Psikolog', 'Psikolojik Danışman', 'Aile Danışmanı', 'Diyetisyen', 'Dil ve Konuşma Terapisti', 'Çok Branşlı Klinik', 'Diğer'] as $prof)
                                    <option value="{{ $prof }}" @selected(old('profession') === $prof)>{{ $prof }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="alaz-field">
                            <label for="q_team">Aktif Uzman Sayısı</label>
                            <select id="q_team" name="team_size">
                                <option value="">Seçiniz</option>
                                @foreach (['1 uzman (Bireysel)', '2 uzman', '3–5 uzman', '6+ uzman'] as $size)
                                    <option value="{{ $size }}" @selected(old('team_size') === $size)>{{ $size }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="alaz-field">
                            <label for="q_profession">İşletme Şehir / Bölge</label>
                            <input id="q_profession" name="profession" type="text" value="{{ old('profession') }}" placeholder="Örn: Eskişehir / Odunpazarı">
                        </div>

                        <div class="alaz-field">
                            <label for="q_team">Şube Sayısı</label>
                            <select id="q_team" name="team_size">
                                <option value="">Seçiniz</option>
                                @foreach (['Tek şube', '2–3 şube', '4+ şube'] as $size)
                                    <option value="{{ $size }}" @selected(old('team_size') === $size)>{{ $size }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="alaz-field">
                        <label for="q_preferred">Size Nasıl Ulaşalım?</label>
                        <select id="q_preferred" name="preferred_contact">
                            <option value="E-posta" @selected(old('preferred_contact') === 'E-posta')>E-posta ile</option>
                            <option value="Telefon" @selected(old('preferred_contact') === 'Telefon')>Telefon ile</option>
                            <option value="Online Görüşme" @selected(old('preferred_contact') === 'Online Görüşme')>Online demo görüşmesi</option>
                        </select>
                    </div>

                    <div class="alaz-field">
                        <label for="q_timeline">Planlanan Başlangıç</label>
                        <select id="q_timeline" name="timeline">
                            <option value="Hemen başlamak istiyorum" @selected(old('timeline') === 'Hemen başlamak istiyorum')>Hemen başlamak istiyorum</option>
                            <option value="1 ay içinde" @selected(old('timeline') === '1 ay içinde')>1 ay içinde</option>
                            <option value="Bilgi ve demo alıyorum" @selected(old('timeline') === 'Bilgi ve demo alıyorum')>Şimdilik bilgi &amp; demo alıyorum</option>
                        </select>
                    </div>

                    <div class="alaz-field">
                        <label for="q_existing">Mevcut Web Siteniz (Varsa)</label>
                        <input id="q_existing" name="existing_site_url" type="text" value="{{ old('existing_site_url') }}" placeholder="https://...">
                    </div>

                    <div class="alaz-field">
                        <label for="q_ref">Referans Kodu (Varsa)</label>
                        <input id="q_ref" name="referral_code" type="text" value="{{ old('referral_code', $defaultRef) }}" placeholder="Örn: ALAZ-XXXX" style="text-transform:uppercase;" data-ref-scope="{{ $refScope }}" autocomplete="off">
                        <div id="q_ref_status" style="margin-top:.35rem; font-size:.82rem; font-weight:500; min-height:1.1rem;" aria-live="polite"></div>
                    </div>

                    <div class="alaz-field is-full">
                        <label for="q_message">İhtiyaçlarınız ve Sorularınız *</label>
                        <textarea id="q_message" name="message" required placeholder="Özel isteklerinizi, beğendiğiniz tema stilini veya merak ettiklerinizi yazabilirsiniz...">{{ old('message') }}</textarea>
                    </div>

                    <div class="alaz-field is-full">
                        <label class="alaz-checkbox">
                            <input type="checkbox" name="kvkk_accepted" value="1" required @checked(old('kvkk_accepted'))>
                            <span>
                                <a href="{{ url('/kvkk') }}" target="_blank" rel="noopener">KVKK Aydınlatma Metni</a>'ni okudum ve teklif/iletişim talebimin değerlendirilmesi için bilgilerimin işlenmesini onaylıyorum.
                            </span>
                        </label>
                    </div>

                    <div class="alaz-field is-full">
                        <button type="submit" class="btn btn-fire" style="width:100%;">
                            Teklif ve Demo Talebi Gönder
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function () {
    var input = document.getElementById('quote_package_input');
    if (!input) return;

    function selectPkg(name) {
        input.value = name;
        document.querySelectorAll('[data-select-package]').forEach(function (btn) {
            btn.classList.toggle('is-selected', btn.getAttribute('data-select-package') === name);
        });
    }

    document.querySelectorAll('[data-select-package]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectPkg(btn.getAttribute('data-select-package'));
        });
    });

    document.querySelectorAll('[data-pick-package]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var pkg = trigger.getAttribute('data-pick-package');
            if (pkg) selectPkg(pkg);
        });
    });

    var refInput = document.getElementById('q_ref');
    var refStatus = document.getElementById('q_ref_status');
    if (refInput && refStatus) {
        var refTimer = null;
        var validateUrl = @json(route('api.referrals.validate'));
        var refScope = refInput.getAttribute('data-ref-scope') || 'all';

        function checkReferralCode(raw) {
            var code = (raw || '').trim().toUpperCase();
            if (!code) {
                refStatus.textContent = '';
                refStatus.style.color = '';
                return;
            }
            refStatus.textContent = 'Referans kodu doğrulanıyor...';
            refStatus.style.color = '#64748b';

            fetch(validateUrl + '?code=' + encodeURIComponent(code) + '&scope=' + encodeURIComponent(refScope), {
                headers: { 'Accept': 'application/json' }
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data && data.valid) {
                        refStatus.textContent = '✓ ' + (data.message || 'Geçerli referans kodu.');
                        refStatus.style.color = '#15803d';
                    } else {
                        refStatus.textContent = '✕ ' + ((data && data.message) || 'Geçersiz referans kodu.');
                        refStatus.style.color = '#b91c1c';
                    }
                })
                .catch(function () {
                    refStatus.textContent = '';
                });
        }

        refInput.addEventListener('input', function () {
            clearTimeout(refTimer);
            var val = refInput.value;
            refTimer = setTimeout(function () { checkReferralCode(val); }, 350);
        });

        if (refInput.value.trim() !== '') {
            checkReferralCode(refInput.value);
        }
    }
})();
</script>
@endpush
