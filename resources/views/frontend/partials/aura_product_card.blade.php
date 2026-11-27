@php
    $badge = $product->badge_text;
    if (!$badge && $product->is_eco_certified) {
        $badge = 'ECO CERTIFIED';
    } elseif (!$badge && $product->is_new_arrival) {
        $badge = 'NEW ARRIVAL';
    } elseif (!$badge && $product->featured) {
        $badge = 'BEST SELLER';
    }
    $colors = json_decode($product->colors ?? '[]', true) ?: [];
    $defaultImg = uploaded_asset($product->thumbnail_img);
    $colorImgMap = [];
    foreach ($colors as $hex) {
        $cObj = \App\Color::where('code', $hex)->first();
        if ($cObj) {
            $stockWithImg = $product->stocks->first(function ($s) use ($cObj) {
                return $s->image && str_starts_with((string) $s->variant, $cObj->name);
            });
            if ($stockWithImg) {
                $colorImgMap[$hex] = uploaded_asset($stockWithImg->image);
            }
        }
    }
@endphp
<div class="aura-product-card">
    <div class="aura-card-media">
        <a href="javascript:void(0)" onclick="showAddToCartModal({{ $product->id }})" class="d-block h-100">
            <img id="aura-card-img-{{ $product->id }}"
                 src="{{ $defaultImg }}"
                 data-default-src="{{ $defaultImg }}"
                 alt="{{ $product->getTranslation('name') }}"
                 onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
        </a>
        @if($badge)
            <span class="aura-card-badge {{ $product->is_eco_certified ? 'eco' : '' }}">{{ $badge }}</span>
        @endif
        <a href="javascript:void(0)" onclick="addToWishList({{ $product->id }})" class="aura-card-wishlist" title="{{ translate('Add to wishlist') }}">
            <i class="la la-heart-o"></i>
        </a>
    </div>

    <div class="aura-card-body">
        @if(count($colors) > 0)
            <div class="d-flex align-items-center mb-2" style="gap: 6px;">
                @foreach(array_slice($colors, 0, 5) as $idx => $hex)
                    @php
                        $cName = optional(\App\Color::where('code', $hex)->first())->name;
                        $cImg = $colorImgMap[$hex] ?? $defaultImg;
                    @endphp
                    <button type="button"
                            class="aura-swatch-dot p-0 {{ $idx === 0 ? 'border-dark' : '' }}"
                            style="background-color: {{ $hex }}; cursor: pointer;"
                            title="{{ $cName }}"
                            onclick="var img = document.getElementById('aura-card-img-{{ $product->id }}'); if (img) { img.src = '{{ $cImg }}'; } $(this).siblings('.aura-swatch-dot').removeClass('border-dark'); $(this).addClass('border-dark');"></button>
                @endforeach
            </div>
        @endif

        <a href="{{ route('product', $product->slug) }}" class="aura-card-title text-truncate text-decoration-none">
            {{ $product->getTranslation('name') }}
        </a>
        <div class="aura-card-subtitle text-truncate">
            {{ $product->getTranslation('subtitle') ?: ($product->fabric_composition ?: translate('Atelier Essential')) }}
        </div>

        <div class="mt-auto d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--aura-border) !important;">
            <div>
                <span class="fw-600 fs-14" style="color: var(--aura-text);">{{ home_discounted_base_price($product->id) }}</span>
                @if(home_base_price($product->id) != home_discounted_base_price($product->id))
                    <del class="fs-11 ml-1" style="color: var(--aura-muted);">{{ home_base_price($product->id) }}</del>
                @endif
            </div>
            <button type="button" onclick="showAddToCartModal({{ $product->id }})" class="btn btn-link p-0 fs-11 fw-600 text-uppercase text-dark" style="letter-spacing: 0.1em;">
                {{ translate('View') }}
            </button>
        </div>
    </div>
</div>
