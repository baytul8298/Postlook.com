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
                    <a href="javascript:void(0);" onclick="openOtpLoginModal()">{{ translate('Login') }}</a>
                    <a href="{{ route('user.registration') }}">{{ translate('Register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Main Sticky Editorial Header -->
<header class="aura-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-2 py-md-3">
            <!-- Left: Mobile Menu Toggle + Brand Logo -->
            <div class="d-flex align-items-center" style="gap: 10px; flex: 1 1 0;">
                <div class="d-lg-none">
                    <a href="javascript:void(0);" class="text-reset p-1" data-toggle="class-toggle" data-target=".aura-mobile-drawer">
                        <i class="las la-bars fs-22"></i>
                    </a>
                </div>

                <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center">
                    @php $header_logo = get_setting('header_logo'); @endphp
                    @if($header_logo != null)
                        <img src="{{ uploaded_asset($header_logo) }}"
                             alt="{{ env('APP_NAME') }}"
                             class="mw-100 h-30px h-md-35px aura-header-logo"
                             style="transform: scale(2); transform-origin: left center;">
                    @else
                        <span class="aura-brand-wordmark">AURA</span>
                    @endif
                </a>
            </div>

            <!-- Center Navigation -->
            <nav class="d-none d-lg-flex align-items-center justify-content-center">
                <a href="{{ route('search') }}" class="aura-nav-link">{{ translate('Clothing') }}</a>
                <a href="{{ route('home') }}#curated-disciplines" class="aura-nav-link">{{ translate('Curated') }}</a>
                <a href="{{ route('home') }}#lookbook" class="aura-nav-link">{{ translate('Lookbook') }}</a>
                <a href="{{ route('home') }}#craft-manifest" class="aura-nav-link">{{ translate('Our Craft') }}</a>
            </nav>

            <!-- Right Actions -->
            <div class="d-flex align-items-center justify-content-end" style="gap: 14px; flex: 1 1 0;">
                <div class="aura-profile-dropdown">
                    <a href="javascript:void(0);" class="aura-profile-trigger text-reset" title="{{ translate('Profile') }}">
                        <i class="las la-user fs-20"></i>
                    </a>
                    <div class="aura-profile-menu">
                        @auth
                            <div class="aura-profile-menu-header">
                                <div class="aura-profile-welcome mb-0">{{ translate('Hello') }}, {{ Auth::user()->name }}</div>
                            </div>
                            <div class="aura-profile-menu-divider"></div>
                            <div class="aura-profile-menu-links">
                                <a href="{{ isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="aura-profile-menu-item">
                                    <i class="las la-th-large"></i>
                                    <span>{{ translate('Dashboard') }}</span>
                                </a>
                                <a href="{{ route('purchase_history.index') }}" class="aura-profile-menu-item">
                                    <i class="las la-shopping-bag"></i>
                                    <span>{{ translate('My Orders') }}</span>
                                </a>
                                <a href="#" class="aura-profile-menu-item">
                                    <i class="las la-truck"></i>
                                    <span>{{ translate('Track Order') }}</span>
                                </a>
                            </div>
                            <div class="aura-profile-menu-divider my-2"></div>
                            <div class="aura-profile-menu-links">
                                <a href="{{ route('logout') }}" class="aura-profile-menu-item">
                                    <i class="las la-sign-out-alt"></i>
                                    <span>{{ translate('Logout') }}</span>
                                </a>
                            </div>
                        @else
                            <div class="aura-profile-menu-header">
                                <div class="aura-profile-welcome">{{ translate('Welcome') }}</div>
                                <div class="aura-profile-auth-links">
                                    <a href="javascript:void(0);" onclick="openOtpLoginModal()">{{ translate('Sign in') }}</a>
                                    <span class="mx-1 text-muted">/</span>
                                    <a href="{{ route('user.registration') }}">{{ translate('Sign up') }}</a>
                                </div>
                            </div>
                            <div class="aura-profile-menu-divider"></div>
                            <div class="aura-profile-menu-links">
                                <a href="#" class="aura-profile-menu-item">
                                    <i class="las la-truck"></i>
                                    <span>{{ translate('Track Order') }}</span>
                                </a>
                                <a href="#" class="aura-profile-menu-item">
                                    <i class="las la-info-circle"></i>
                                    <span>{{ translate('About Us') }}</span>
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
                <a href="javascript:void(0);" class="text-reset" onclick="openSearchModal()" title="{{ translate('Search') }}">
                    <i class="las la-search fs-20"></i>
                </a>
                <a href="{{ route('wishlists.index') }}" class="text-reset d-none d-sm-inline-block" title="{{ translate('Wishlist') }}">
                    <i class="la la-heart-o fs-20"></i>
                </a>
                <div class="nav-cart-box dropdown d-none d-lg-block" id="cart_items">
                    @include('frontend.partials.cart')
                </div>
                {{-- <a href="{{ route('home') }}#selected-garments" class="aura-btn-dark d-none d-md-inline-flex py-2 px-3" style="font-size: 10px;">
                    {{ translate('Shop Now') }}
                </a> --}}
            </div>
        </div>
    </div>

    <!-- Mobile Nav Drawer -->
    <div class="aura-mobile-drawer d-lg-none border-top bg-white py-3">
        <div class="container d-flex flex-column" style="gap: 8px;">
            <a href="{{ route('search') }}" class="aura-nav-link">{{ translate('Clothing') }}</a>
            <a href="{{ route('home') }}#curated-disciplines" class="aura-nav-link">{{ translate('Curated') }}</a>
            <a href="{{ route('home') }}#lookbook" class="aura-nav-link">{{ translate('Lookbook') }}</a>
            <a href="{{ route('home') }}#craft-manifest" class="aura-nav-link">{{ translate('Our Craft') }}</a>
            @auth
                <a href="{{ isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="aura-nav-link">{{ translate('My Account') }}</a>
                <a href="{{ route('logout') }}" class="aura-nav-link text-danger">{{ translate('Logout') }}</a>
            @else
                <a href="javascript:void(0);" onclick="openOtpLoginModal()" class="aura-nav-link">{{ translate('Login') }}</a>
            @endauth
        </div>
    </div>
</header>

<style>
    .aura-mobile-drawer {
        display: none;
    }
    .aura-mobile-drawer.active {
        display: block;
    }
    .aura-profile-dropdown {
        position: relative;
        display: inline-flex;
        align-items: center;
    }
    .aura-profile-trigger {
        display: inline-flex;
        align-items: center;
        padding: 6px 2px;
        transition: color 0.2s ease;
    }
    .aura-profile-dropdown:hover .aura-profile-trigger {
        color: #ff3f6c !important;
    }
    .aura-profile-menu {
        position: absolute;
        top: 100%;
        right: -40px;
        width: 220px;
        background-color: #FFFFFF;
        border: 1px solid #E6E2DC;
        border-radius: 4px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.10);
        padding: 16px 0 10px;
        z-index: 1050;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(6px);
        transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
    }
    .aura-profile-dropdown:hover .aura-profile-menu,
    .aura-profile-dropdown:focus-within .aura-profile-menu {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }
    .aura-profile-menu-header {
        padding: 0 20px 14px;
    }
    .aura-profile-welcome {
        font-size: 14px;
        font-weight: 700;
        color: #181818;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .aura-profile-auth-links {
        font-size: 13px;
        font-weight: 600;
    }
    .aura-profile-auth-links a {
        color: #ff3f6c;
        text-decoration: none;
    }
    .aura-profile-auth-links a:hover {
        text-decoration: underline;
    }
    .aura-profile-menu-divider {
        height: 1px;
        background-color: #E6E2DC;
        margin: 0 0 8px;
    }
    .aura-profile-menu-links {
        display: flex;
        flex-direction: column;
    }
    .aura-profile-menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 9px 20px;
        font-size: 13px;
        color: #4A4A4A;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .aura-profile-menu-item i {
        font-size: 16px;
        color: #8C8C8C;
        width: 18px;
        text-align: center;
    }
    .aura-profile-menu-item:hover {
        background-color: #FAF9F7;
        color: #181818;
        text-decoration: none;
    }
    .aura-profile-menu-item:hover i {
        color: #181818;
    }
</style>
