<!-- Top Announcement Bar -->
<div class="aura-announcement">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="text-truncate">
                {{ get_setting('top_announcement_text') ?: 'Complimentary Express Shipping on Orders Over $200' }}
            </div>
            <div class="d-none d-md-flex align-items-center gap-3" style="gap: 18px;">
                <a href="{{ route('home') }}#craft-manifest">{{ translate('Our Craft') }}</a>
                @auth
                    @if(isAdmin())
                        <a href="{{ route('admin.dashboard') }}">{{ translate('My Panel') }}</a>
                    @else
                        <a href="{{ route('dashboard') }}">{{ translate('My Account') }}</a>
                    @endif
                    <a href="{{ route('logout') }}">{{ translate('Logout') }}</a>
                @else
                    <a href="{{ route('user.login') }}">{{ translate('Login') }}</a>
                    <a href="{{ route('user.registration') }}">{{ translate('Register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Main Sticky Editorial Header -->
<header class="aura-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-3">
            <!-- Left Navigation -->
            <nav class="d-none d-lg-flex align-items-center">
                <a href="{{ route('search') }}" class="aura-nav-link pl-0">{{ translate('Clothing') }}</a>
                <a href="{{ route('home') }}#curated-disciplines" class="aura-nav-link">{{ translate('Curated') }}</a>
                <a href="{{ route('home') }}#lookbook" class="aura-nav-link">{{ translate('Lookbook') }}</a>
                <a href="{{ route('home') }}#craft-manifest" class="aura-nav-link">{{ translate('Our Craft') }}</a>
            </nav>

            <!-- Mobile Menu Toggle -->
            <div class="d-lg-none">
                <a href="javascript:void(0);" class="text-reset p-1" data-toggle="class-toggle" data-target=".aura-mobile-drawer">
                    <i class="las la-bars fs-22"></i>
                </a>
            </div>

            <!-- Center Brand Logo -->
            <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center">
                @php $header_logo = get_setting('header_logo'); @endphp
                @if($header_logo != null)
                    <img src="{{ uploaded_asset($header_logo) }}" alt="{{ env('APP_NAME') }}" class="mw-100 h-30px h-md-35px">
                @else
                    <span class="aura-brand-wordmark">AURA</span>
                @endif
            </a>

            <!-- Right Actions -->
            <div class="d-flex align-items-center" style="gap: 14px;">
                <a href="javascript:void(0);" class="text-reset" data-toggle="class-toggle" data-target=".aura-search-drawer" title="{{ translate('Search') }}">
                    <i class="las la-search fs-20"></i>
                </a>
                <a href="{{ route('wishlists.index') }}" class="text-reset d-none d-sm-inline-block" title="{{ translate('Wishlist') }}">
                    <i class="la la-heart-o fs-20"></i>
                </a>
                <div class="nav-cart-box dropdown" id="cart_items">
                    @include('frontend.partials.cart')
                </div>
                <a href="{{ route('home') }}#selected-garments" class="aura-btn-dark d-none d-md-inline-flex py-2 px-3" style="font-size: 10px;">
                    {{ translate('Shop Now') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Collapsible Search Drawer -->
    <div class="aura-search-drawer d-none border-top bg-white py-3" style="border-color: var(--aura-border) !important;">
        <div class="container">
            <div class="position-relative">
                <form action="{{ route('search') }}" method="GET" class="stop-propagation">
                    <div class="input-group">
                        <input type="text" class="form-control border-0 bg-light" id="search" name="q" placeholder="{{ translate('Search garments, fabrics, collections...') }}" autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn aura-btn-dark" type="submit">{{ translate('Search') }}</button>
                        </div>
                    </div>
                </form>
                <div class="typed-search-box stop-propagation document-click-d-none d-none bg-white rounded shadow-lg position-absolute left-0 top-100 w-100" style="min-height: 150px; z-index: 1050;">
                    <div class="search-preloader absolute-top-center">
                        <div class="dot-loader"><div></div><div></div><div></div></div>
                    </div>
                    <div class="search-nothing d-none p-3 text-center fs-14"></div>
                    <div id="search-content" class="text-left"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Nav Drawer -->
    <div class="aura-mobile-drawer d-none d-lg-none border-top bg-white py-3">
        <div class="container d-flex flex-column" style="gap: 8px;">
            <a href="{{ route('search') }}" class="aura-nav-link">{{ translate('Clothing') }}</a>
            <a href="{{ route('home') }}#curated-disciplines" class="aura-nav-link">{{ translate('Curated') }}</a>
            <a href="{{ route('home') }}#lookbook" class="aura-nav-link">{{ translate('Lookbook') }}</a>
            <a href="{{ route('home') }}#craft-manifest" class="aura-nav-link">{{ translate('Our Craft') }}</a>
            @auth
                <a href="{{ isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="aura-nav-link">{{ translate('My Account') }}</a>
                <a href="{{ route('logout') }}" class="aura-nav-link text-danger">{{ translate('Logout') }}</a>
            @else
                <a href="{{ route('user.login') }}" class="aura-nav-link">{{ translate('Login') }}</a>
            @endauth
        </div>
    </div>
</header>
