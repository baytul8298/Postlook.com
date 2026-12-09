@extends('frontend.layouts.app')

@section('content')
@php
    $heroStats = json_decode(get_setting('hero_stats_json') ?? '[]', true);
    if (empty($heroStats)) {
        $heroStats = [
            ['value' => '100%', 'label' => 'Organic Materials'],
            ['value' => '30-Day', 'label' => 'Complimentary Returns'],
            ['value' => '4.9/5', 'label' => 'Client Rating'],
        ];
    }
    $heroImage = $heroSlide
        ? (is_numeric($heroSlide->photo) ? uploaded_asset($heroSlide->photo) : my_asset($heroSlide->photo))
        : static_asset('assets/img/placeholder-rect.jpg');
    $spotlightProduct = optional($heroSlide)->featuredProduct;
@endphp

<!-- 1. Split Editorial Hero -->
<section class="aura-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 pr-lg-5 mb-4 mb-lg-0">
                <div class="aura-eyebrow">
                    {{ optional($heroSlide)->eyebrow_text ?: 'AUTUMN / WINTER 2026 COLLECTION' }}
                </div>
                <h1 class="aura-hero-title">
                    {!! nl2br(e(optional($heroSlide)->title ?: "Sculpted Form,\nTimeless Presence.")) !!}
                </h1>
                <p class="aura-hero-subtitle">
                    {{ optional($heroSlide)->subtitle ?: 'Architectural silhouettes crafted from traceable organic cottons, extra-fine merino wool, and enduring European linens.' }}
                </p>
                <div class="d-flex flex-wrap align-items-center aura-hero-cta-group" style="gap: 10px;">
                    <a href="{{ optional($heroSlide)->cta_primary_url ?: route('search') }}" class="aura-btn-dark">
                        {{ optional($heroSlide)->cta_primary_text ?: translate('Explore Collection') }}
                        <i class="las la-arrow-right"></i>
                    </a>
                    <a href="{{ optional($heroSlide)->cta_secondary_url ?: '#lookbook' }}" class="aura-btn-outline">
                        {{ optional($heroSlide)->cta_secondary_text ?: translate('View Lookbook') }}
                    </a>
                </div>

                <div class="aura-hero-stats">
                    <div class="row">
                        @foreach($heroStats as $stat)
                            <div class="col-4">
                                <div class="aura-hero-stat-val">{{ $stat['value'] ?? '' }}</div>
                                <div class="aura-hero-stat-lbl">{{ $stat['label'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="aura-hero-media">
                    <div class="aura-hero-img-wrap">
                        <img src="{{ $heroImage }}" alt="{{ optional($heroSlide)->title ?: 'Editorial Hero' }}"
                             onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                    </div>

                    @if(optional($heroSlide)->badge_text)
                        <span class="aura-hero-pill">{{ $heroSlide->badge_text }}</span>
                    @else
                        <span class="aura-hero-pill">{{ translate('Limited Edition Drop') }}</span>
                    @endif

                    @if($spotlightProduct)
                        <div class="aura-hero-spotlight">
                            <img src="{{ uploaded_asset($spotlightProduct->thumbnail_img) }}"
                                 alt="{{ $spotlightProduct->getTranslation('name') }}"
                                 class="rounded" style="width: 52px; height: 64px; object-fit: cover;">
                            <div class="flex-grow-1 min-w-0">
                                <div class="aura-eyebrow" style="font-size: 9px;">{{ translate('Featured Piece') }}</div>
                                <div class="fw-600 fs-13 text-truncate">{{ $spotlightProduct->getTranslation('name') }}</div>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="fs-12 fw-600">{{ home_discounted_base_price($spotlightProduct->id) }}</span>
                                    <a href="javascript:void(0)" onclick="showAddToCartModal({{ $spotlightProduct->id }})" class="fs-11 text-dark fw-600 text-underline">
                                        {{ translate('Inspect') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Curated Disciplines (4-Column Category Showcase) -->
<section id="curated-disciplines" class="aura-section">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-6">
                <div class="aura-eyebrow mb-2">{{ translate('Explore By Category') }}</div>
                <h2 class="aura-section-title mb-0">{{ translate('Curated Disciplines') }}</h2>
            </div>
            <div class="col-lg-6 text-lg-right mt-2 mt-lg-0">
                <p class="mb-0 fs-13 ml-lg-auto" style="color: var(--aura-muted); max-width: 380px;">
                    {{ translate('Thoughtfully organized wardrobe essentials designed to pair effortlessly across seasons.') }}
                </p>
            </div>
        </div>

        <div class="row gutters-10">
            @foreach($curatedCategories as $category)
                <div class="col-6 col-lg-3 mb-3">
                    <a href="{{ route('products.category', $category->slug) }}" class="aura-discipline-card text-decoration-none">
                        <img src="{{ uploaded_asset($category->banner) }}"
                             alt="{{ $category->getTranslation('name') }}"
                             onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                        <div class="aura-discipline-overlay">
                            <div class="aura-discipline-title">{{ $category->getTranslation('name') }}</div>
                            @if($category->getTranslation('tagline'))
                                <div class="aura-discipline-tagline">{{ $category->getTranslation('tagline') }}</div>
                            @endif
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. Selected Garments (Filterable Product Grid) -->
<section id="selected-garments" class="aura-section pt-0">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-5 mb-3 mb-lg-0">
                <div class="aura-eyebrow mb-2">{{ translate('Curated Selection') }}</div>
                <h2 class="aura-section-title mb-0">{{ translate('Selected Garments') }}</h2>
            </div>
            <div class="col-lg-7">
                <div class="aura-filter-tabs justify-content-lg-end">
                    <button type="button" class="aura-filter-tab active" data-category="all">{{ translate('All Pieces') }}</button>
                    @foreach($filterCategories as $fCat)
                        <button type="button" class="aura-filter-tab" data-category="{{ $fCat->id }}">{{ $fCat->getTranslation('name') }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row gutters-10" id="selected-garments-grid">
            @foreach($selectedProducts as $product)
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    @include('frontend.partials.aura_product_card', ['product' => $product])
                </div>
            @endforeach
        </div>

        <div class="aura-archive-banner d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <div class="mb-3 mb-md-0">
                <div class="aura-eyebrow mb-1" style="color: var(--aura-text);">{{ get_setting('archive_cta_title') ?: 'LOOKING FOR SOMETHING SPECIFIC?' }}</div>
                <div class="fs-13" style="color: var(--aura-muted);">{{ get_setting('archive_cta_subtitle') ?: 'Explore our complete seasonal archive and atelier essentials.' }}</div>
            </div>
            <a href="{{ get_setting('archive_cta_url') ?: route('search') }}" class="aura-btn-dark">
                {{ translate('Explore Full Archive') }}
            </a>
        </div>
    </div>
</section>

<!-- 4. The Modern Uniform (Interactive Lookbook Hotspots) -->
@if($lookbook)
<section id="lookbook" class="aura-lookbook-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="aura-eyebrow mb-2" style="color: #A9A49C;">
                {{ $lookbook->eyebrow_text ?: translate('The Seasonal Edit') }}
            </div>
            <h2 class="aura-section-title text-white mb-2">{{ $lookbook->title }}</h2>
            @if($lookbook->subtitle)
                <p class="fs-13 mx-auto mb-0" style="color: #B6B1A9; max-width: 520px;">{{ $lookbook->subtitle }}</p>
            @endif
        </div>

        <div class="aura-lookbook-canvas">
            <img src="{{ uploaded_asset($lookbook->image) }}"
                 alt="{{ $lookbook->title }}"
                 onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">

            @foreach($lookbook->hotspots as $spot)
                @if($spot->product)
                    <button type="button"
                            class="aura-hotspot-pin"
                            style="left: {{ $spot->x_percent }}%; top: {{ $spot->y_percent }}%;"
                            title="{{ $spot->custom_label ?: $spot->product->getTranslation('name') }}"
                            onclick="showAddToCartModal({{ $spot->product->id }})">
                        {{ $spot->hotspot_number }}
                    </button>
                @endif
            @endforeach

            <div class="aura-lookbook-hint">
                <span>{{ $lookbook->hint_text ?: translate('Click any numbered pin to inspect & shop individual garments') }}</span>
                <span class="aura-eyebrow" style="color: #D8D3CA;">{{ $lookbook->hotspots->count() }} {{ translate('Pieces') }}</span>
            </div>
        </div>

        @if($lookbook->quote_text)
            <div class="text-center mt-4 pt-2">
                <p class="aura-serif fs-20 mb-1" style="color: #EAE6DF;">"{{ $lookbook->quote_text }}"</p>
                @if($lookbook->quote_author)
                    <div class="aura-eyebrow" style="color: #9C978E;">— {{ $lookbook->quote_author }}</div>
                @endif
            </div>
        @endif
    </div>
</section>
@else
<section id="lookbook" class="aura-lookbook-section">
    <div class="container text-center">
        <div class="aura-eyebrow mb-2" style="color: #A9A49C;">{{ translate('The Seasonal Edit') }}</div>
        <h2 class="aura-section-title text-white mb-2">{{ translate('The Modern Uniform') }}</h2>
        <p class="fs-13 mx-auto mb-0" style="color: #B6B1A9; max-width: 500px;">
            {{ translate('Add an active Lookbook from Admin → Content → Lookbooks to display interactive shop-the-look hotspots here.') }}
        </p>
    </div>
</section>
@endif

<!-- 5. The Craft Manifest -->
<section id="craft-manifest" class="aura-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="aura-eyebrow mb-2">{{ translate('Our Philosophy') }}</div>
            <h2 class="aura-section-title mb-2">{{ get_setting('craft_section_title') ?: translate('The Craft Manifest') }}</h2>
            <p class="fs-13 mx-auto mb-0" style="color: var(--aura-muted); max-width: 520px;">
                {{ get_setting('craft_section_subtitle') ?: translate('Every garment is built with intention, precision, and enduring materials.') }}
            </p>
        </div>

        <div class="row gutters-10">
            @foreach($craftPillars as $pillar)
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="aura-craft-card">
                        <div class="aura-craft-icon">
                            <i class="{{ $pillar->icon ?: 'las la-leaf' }}"></i>
                        </div>
                        <h5 class="aura-serif fs-20 fw-600 mb-2">{{ $pillar->title }}</h5>
                        <p class="fs-12 mb-0" style="color: var(--aura-muted); line-height: 1.65;">
                            {{ $pillar->description }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 6. Press Mentions & Verified Testimonials -->
<section id="press-testimonials" class="aura-section pt-0">
    <div class="container">
        @if($pressMentions->count() > 0)
            <div class="aura-press-strip">
                <div class="row align-items-center text-center">
                    @foreach($pressMentions as $press)
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <span class="aura-press-name">{{ $press->publication_name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($featuredReviews->count() > 0)
            <div class="row gutters-10">
                @foreach($featuredReviews as $review)
                    <div class="col-md-4 mb-3">
                        <div class="aura-review-card d-flex flex-column">
                            <div class="mb-3 text-warning fs-14">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="las la-star {{ $i <= $review->rating ? '' : 'opacity-40' }}"></i>
                                @endfor
                            </div>
                            <p class="fs-13 mb-4 flex-grow-1" style="line-height: 1.65; color: var(--aura-text);">
                                "{{ Str::limit($review->comment, 160) }}"
                            </p>
                            <div class="d-flex align-items-center pt-2 border-top" style="border-color: var(--aura-border) !important; gap: 10px;">
                                <div class="rounded-circle bg-dark text-white d-inline-flex align-items-center justify-content-center fs-12 fw-600" style="width: 34px; height: 34px;">
                                    {{ strtoupper(substr(optional($review->user)->name ?? 'C', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-600 fs-12">{{ optional($review->user)->name ?? translate('Verified Client') }}</div>
                                    <div class="fs-11" style="color: var(--aura-muted);">
                                        {{ $review->reviewer_title ?: translate('Verified Buyer') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 7. Join The Atelier Circle (Newsletter) -->
<section id="atelier-newsletter" class="aura-newsletter">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 520px;">
            <div class="aura-eyebrow mb-2">{{ translate('Private Access') }}</div>
            <h2 class="aura-section-title mb-2">{{ get_setting('newsletter_title') ?: translate('Join The Atelier Circle') }}</h2>
            <p class="fs-13 mb-4" style="color: var(--aura-muted);">
                {{ get_setting('newsletter_subtitle') ?: translate('Receive private access to seasonal drops, archival releases, and atelier notes.') }}
            </p>
            <form action="{{ route('subscribers.store') }}" method="POST" class="d-flex flex-column flex-sm-row" style="gap: 8px;">
                @csrf
                <input type="email" name="email" class="form-control bg-white" placeholder="{{ translate('Enter your email address') }}" required style="height: 44px; border-color: var(--aura-border);">
                <button type="submit" class="aura-btn-dark" style="height: 44px; white-space: nowrap;">
                    {{ translate('Subscribe') }}
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    $(document).on('click', '.aura-filter-tab', function () {
        var $btn = $(this);
        var categoryId = $btn.data('category');
        $('.aura-filter-tab').removeClass('active');
        $btn.addClass('active');

        $('#selected-garments-grid').css('opacity', 0.5);
        $.post('{{ route('home.garments.filter') }}', {
            _token: '{{ csrf_token() }}',
            category_id: categoryId
        }, function (res) {
            $('#selected-garments-grid').html(res.html).css('opacity', 1);
        });
    });
</script>
@endsection
