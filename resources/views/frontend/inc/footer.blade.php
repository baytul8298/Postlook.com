<footer class="aura-footer">
    <div class="container">
        <div class="row pb-5 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
            <div class="col-lg-4 mb-4 mb-lg-0 pr-lg-5">
                <a href="{{ route('home') }}" class="d-inline-block mb-3 text-decoration-none">
                    @if(get_setting('footer_logo') != null)
                        <img src="{{ uploaded_asset(get_setting('footer_logo')) }}" alt="{{ env('APP_NAME') }}" class="mw-100 h-50px h-md-80px" style="transform: scale(1.2); transform-origin: left center;">
                    @else
                        <span class="aura-brand-wordmark text-white">AURA</span>
                    @endif
                </a>
                <p class="fs-12 mb-3" style="color: #9F9A92; line-height: 1.7;">
                    {!! get_setting('about_us_description') ?: 'Architectural silhouettes and enduring wardrobe essentials crafted from traceable natural fibers.' !!}
                </p>
                <div class="d-flex align-items-center" style="gap: 14px;">
                    @if(get_setting('facebook_link'))
                        <a href="{{ get_setting('facebook_link') }}" target="_blank"><i class="lab la-facebook-f fs-16"></i></a>
                    @endif
                    @if(get_setting('instagram_link'))
                        <a href="{{ get_setting('instagram_link') }}" target="_blank"><i class="lab la-instagram fs-16"></i></a>
                    @endif
                    @if(get_setting('twitter_link'))
                        <a href="{{ get_setting('twitter_link') }}" target="_blank"><i class="lab la-twitter fs-16"></i></a>
                    @endif
                    @if(get_setting('youtube_link'))
                        <a href="{{ get_setting('youtube_link') }}" target="_blank"><i class="lab la-youtube fs-16"></i></a>
                    @endif
                </div>
            </div>

            <div class="col-6 col-lg-2 mb-4 mb-lg-0">
                <div class="aura-eyebrow text-white mb-3">{{ translate('Collections') }}</div>
                <ul class="list-unstyled fs-12 mb-0" style="line-height: 2.2;">
                    <li><a href="{{ route('search') }}">{{ translate('All Garments') }}</a></li>
                    <li><a href="{{ route('home') }}#curated-disciplines">{{ translate('Curated Disciplines') }}</a></li>
                    <li><a href="{{ route('home') }}#lookbook">{{ translate('Lookbook') }}</a></li>
                    <li><a href="{{ route('categories.all') }}">{{ translate('All Categories') }}</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3 mb-4 mb-lg-0">
                <div class="aura-eyebrow text-white mb-3">{{ translate('Client Care') }}</div>
                <ul class="list-unstyled fs-12 mb-0" style="line-height: 2.2;">
                    <li><a href="{{ route('terms') }}">{{ translate('Terms & Conditions') }}</a></li>
                    <li><a href="{{ route('returnpolicy') }}">{{ translate('Return & Exchange Policy') }}</a></li>
                    <li><a href="{{ route('supportpolicy') }}">{{ translate('Support Policy') }}</a></li>
                    <li><a href="{{ route('privacypolicy') }}">{{ translate('Privacy Policy') }}</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <div class="aura-eyebrow text-white mb-3">{{ translate('Atelier') }}</div>
                <ul class="list-unstyled fs-12 mb-0" style="line-height: 2; color: #9F9A92;">
                    @if(get_setting('contact_address'))
                        <li>{{ get_setting('contact_address') }}</li>
                    @endif
                    @if(get_setting('contact_phone'))
                        <li>{{ get_setting('contact_phone') }}</li>
                    @endif
                    @if(get_setting('contact_email'))
                        <li>{{ get_setting('contact_email') }}</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="row align-items-center pt-4 fs-12" style="color: #8C8780;">
            <div class="col-md-6 text-center text-md-left mb-2 mb-md-0">
                {!! get_setting('frontend_copyright_text') ?: '&copy; ' . date('Y') . ' ' . config('app.name') . '. All rights reserved.' !!}
            </div>
            <div class="col-md-6 text-center text-md-right">
                @if(get_setting('payment_method_images') != null)
                    @foreach(explode(',', get_setting('payment_method_images')) as $value)
                        <img src="{{ uploaded_asset($value) }}" height="24" class="ml-1">
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</footer>

<div class="aiz-mobile-bottom-nav d-xl-none fixed-bottom bg-white shadow-lg border-top">
    <div class="d-flex justify-content-around align-items-center">
        <a href="{{ route('home') }}" class="text-reset flex-grow-1 text-center py-3 border-right {{ areActiveRoutes(['home'],'bg-soft-primary')}}">
            <i class="las la-home la-2x"></i>
        </a>
        <a href="{{ route('categories.all') }}" class="text-reset flex-grow-1 text-center py-3 border-right {{ areActiveRoutes(['categories.all'],'bg-soft-primary')}}">
            <i class="las la-list-ul la-2x"></i>
        </a>
        <a href="{{ route('cart') }}" class="text-reset flex-grow-1 text-center py-3 border-right {{ areActiveRoutes(['cart'],'bg-soft-primary')}}">
            <span class="d-inline-block position-relative px-2">
                <i class="las la-shopping-cart la-2x"></i>
                <span class="badge badge-circle badge-primary position-absolute absolute-top-right" id="cart_items_sidenav">{{ Session::has('cart') ? count(Session::get('cart')) : 0 }}</span>
            </span>
        </a>
        @if(Auth::check())
            <a href="{{ isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="text-reset flex-grow-1 text-center py-2">
                <span class="avatar avatar-sm d-block mx-auto">
                    <img src="{{ static_asset('assets/img/avatar-place.png') }}">
                </span>
            </a>
        @else
            <a href="javascript:void(0);" onclick="openOtpLoginModal()" class="text-reset flex-grow-1 text-center py-2">
                <span class="avatar avatar-sm d-block mx-auto">
                    <img src="{{ static_asset('assets/img/avatar-place.png') }}">
                </span>
            </a>
        @endif
    </div>
</div>
