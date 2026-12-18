@php
    $informationTabs = [
        [
            'key' => 'activities',
            'label' => 'Galeri Kegiatan',
            'eyebrow' => 'Aktivitas Bankir Academy',
            'title' => 'Cerita dari kegiatan dan kolaborasi kami',
            'description' => 'Lihat dokumentasi kegiatan Bankir Academy bersama peserta, mitra, dan komunitas perbankan.',
            'items' => $data['activities'] ?? collect(),
            'listingRoute' => 'frontend.activities.index',
            'detailRoute' => 'frontend.activities.show',
            'empty' => 'Belum ada dokumentasi kegiatan yang tersedia.',
            'moreLabel' => 'Lihat Semua Kegiatan',
        ],
        [
            'key' => 'news',
            'label' => 'Berita',
            'eyebrow' => 'Berita Terkini',
            'title' => 'Kabar terbaru dari Bankir Academy',
            'description' => 'Ikuti kabar, program, dan informasi terbaru untuk ekosistem perbankan Indonesia.',
            'items' => $data['news'] ?? collect(),
            'listingRoute' => 'frontend.news.index',
            'detailRoute' => 'frontend.news.show',
            'empty' => 'Belum ada berita terbaru yang tersedia.',
            'moreLabel' => 'Lihat Semua Berita',
        ],
    ];
    $hasInformation = collect($informationTabs)->contains(fn ($tab) => $tab['items']->isNotEmpty());
    $activeInformationTab = collect($informationTabs)->first(fn ($tab) => $tab['items']->isNotEmpty())['key'] ?? 'activities';
@endphp

@if ($hasInformation)
    <section class="section homepage-information" id="informasi-home">
        <div class="container">
            @include('frontend.components.section-head', [
                'eyebrow' => 'Informasi Bankir Academy',
                'title' => 'Cerita, kabar, dan kegiatan terbaru',
                'description' => 'Jelajahi informasi terbaru Bankir Academy dalam satu ruang yang mudah diikuti.',
            ])

            <div class="homepage-information-tabs" role="tablist" aria-label="Pilih informasi homepage">
                @foreach ($informationTabs as $tab)
                    <button id="homepage-information-tab-{{ $tab['key'] }}"
                        class="homepage-information-tab{{ $activeInformationTab === $tab['key'] ? ' is-active' : '' }}" type="button"
                        role="tab" aria-selected="{{ $activeInformationTab === $tab['key'] ? 'true' : 'false' }}"
                        aria-controls="homepage-information-{{ $tab['key'] }}"
                        data-home-information-tab="{{ $tab['key'] }}">
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>

            @foreach ($informationTabs as $tab)
                <div class="homepage-information-panel{{ $activeInformationTab === $tab['key'] ? ' is-active' : '' }}"
                    id="homepage-information-{{ $tab['key'] }}" role="tabpanel"
                    aria-labelledby="homepage-information-tab-{{ $tab['key'] }}"
                    data-home-information-panel="{{ $tab['key'] }}" tabindex="0"
                    @if ($activeInformationTab !== $tab['key']) hidden @endif>
                    <div class="homepage-information-panel__head">
                        <div>
                            <span class="eyebrow">{{ $tab['eyebrow'] }}</span>
                            <h3>{{ $tab['title'] }}</h3>
                        </div>
                        <p>{{ $tab['description'] }}</p>
                    </div>

                    @if ($tab['items']->isNotEmpty())
                        <div class="homepage-information-slider" data-home-information-slider tabindex="0"
                            aria-label="{{ $tab['label'] }} terbaru">
                            <div class="homepage-information-track">
                                @foreach ($tab['items'] as $index => $item)
                                    @php($image = $item->bannerImages->first())
                                    <article class="homepage-information-slide" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                                        <a class="homepage-information-slide__media" href="{{ route($tab['detailRoute'], $item->slug) }}"
                                            aria-label="Baca {{ $item->title }}">
                                            @if ($image)
                                                <img src="{{ $image->url }}" alt="{{ $item->title }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                                            @else
                                                <span class="homepage-information-slide__fallback" aria-hidden="true">
                                                    <i class="{{ $tab['key'] === 'activities' ? 'fas fa-images' : 'far fa-newspaper' }}"></i>
                                                </span>
                                            @endif
                                        </a>
                                        <div class="homepage-information-slide__overlay">
                                            <span class="homepage-information-slide__badge">{{ $tab['label'] }}</span>
                                            <time datetime="{{ optional($item->published_at ?? $item->created_at)->toDateString() }}">
                                                {{ optional($item->published_at ?? $item->created_at)->translatedFormat('d F Y') }}
                                            </time>
                                            <h4><a href="{{ route($tab['detailRoute'], $item->slug) }}">{{ $item->title }}</a></h4>
                                            <p>{{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 180) }}</p>
                                            <a class="homepage-information-slide__link" href="{{ route($tab['detailRoute'], $item->slug) }}">
                                                Baca Selengkapnya <span aria-hidden="true">→</span>
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            @if ($tab['items']->count() > 1)
                                <button class="homepage-information-control homepage-information-control--prev" type="button"
                                    data-home-information-prev aria-label="{{ $tab['label'] }} sebelumnya">
                                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                                </button>
                                <button class="homepage-information-control homepage-information-control--next" type="button"
                                    data-home-information-next aria-label="{{ $tab['label'] }} berikutnya">
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </button>
                                <div class="homepage-information-dots" role="tablist" aria-label="Pilih {{ strtolower($tab['label']) }}">
                                    @foreach ($tab['items'] as $index => $item)
                                        <button class="homepage-information-dot{{ $index === 0 ? ' is-active' : '' }}" type="button"
                                            data-home-information-dot="{{ $index }}" role="tab"
                                            aria-label="Tampilkan {{ strtolower($tab['label']) }} {{ $index + 1 }}"
                                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}"></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="homepage-information-empty">{{ $tab['empty'] }}</div>
                    @endif

                    <div class="homepage-information-more">
                        <a class="btn btn-outline" href="{{ route($tab['listingRoute']) }}">
                            {{ $tab['moreLabel'] }} <span class="icon-arrow" aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @push('frontend-scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var tabs = Array.from(document.querySelectorAll('[data-home-information-tab]'));
                var panels = Array.from(document.querySelectorAll('[data-home-information-panel]'));
                if (!tabs.length) return;

                function activateTab(key) {
                    tabs.forEach(function(tab) {
                        var active = tab.dataset.homeInformationTab === key;
                        tab.classList.toggle('is-active', active);
                        tab.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    panels.forEach(function(panel) {
                        var active = panel.dataset.homeInformationPanel === key;
                        panel.classList.toggle('is-active', active);
                        panel.hidden = !active;
                    });
                }

                tabs.forEach(function(tab, index) {
                    tab.addEventListener('click', function() {
                        activateTab(tab.dataset.homeInformationTab);
                    });
                    tab.addEventListener('keydown', function(event) {
                        var nextIndex;
                        if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                        if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                        if (event.key === 'Home') nextIndex = 0;
                        if (event.key === 'End') nextIndex = tabs.length - 1;
                        if (nextIndex === undefined) return;
                        event.preventDefault();
                        tabs[nextIndex].focus();
                        activateTab(tabs[nextIndex].dataset.homeInformationTab);
                    });
                });

                document.querySelectorAll('[data-home-information-slider]').forEach(function(slider) {
                    var track = slider.querySelector('.homepage-information-track');
                    var slides = Array.from(slider.querySelectorAll('.homepage-information-slide'));
                    var dots = Array.from(slider.querySelectorAll('[data-home-information-dot]'));
                    var current = 0;
                    var timer;

                    if (slides.length < 2) return;

                    function showSlide(index) {
                        current = (index + slides.length) % slides.length;
                        track.style.transform = 'translateX(-' + (current * 100) + '%)';
                        slides.forEach(function(slide, slideIndex) {
                            slide.setAttribute('aria-hidden', slideIndex === current ? 'false' : 'true');
                        });
                        dots.forEach(function(dot, dotIndex) {
                            var active = dotIndex === current;
                            dot.classList.toggle('is-active', active);
                            dot.setAttribute('aria-selected', active ? 'true' : 'false');
                        });
                    }

                    function startAutoPlay() {
                        clearInterval(timer);
                        timer = setInterval(function() { showSlide(current + 1); }, 6000);
                    }

                    slider.querySelector('[data-home-information-prev]').addEventListener('click', function() {
                        showSlide(current - 1);
                        startAutoPlay();
                    });
                    slider.querySelector('[data-home-information-next]').addEventListener('click', function() {
                        showSlide(current + 1);
                        startAutoPlay();
                    });
                    dots.forEach(function(dot, dotIndex) {
                        dot.addEventListener('click', function() {
                            showSlide(dotIndex);
                            startAutoPlay();
                        });
                    });
                    slider.addEventListener('mouseenter', function() { clearInterval(timer); });
                    slider.addEventListener('mouseleave', startAutoPlay);
                    slider.addEventListener('focusin', function() { clearInterval(timer); });
                    slider.addEventListener('focusout', function(event) {
                        if (!slider.contains(event.relatedTarget)) startAutoPlay();
                    });
                    slider.addEventListener('keydown', function(event) {
                        if (event.key === 'ArrowLeft') showSlide(current - 1);
                        if (event.key === 'ArrowRight') showSlide(current + 1);
                    });
                    startAutoPlay();
                });
            });
        </script>
    @endpush
@endif
