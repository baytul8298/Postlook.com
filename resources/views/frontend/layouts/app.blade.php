<!DOCTYPE html>
@if(\App\Language::where('code', Session::get('locale', Config::get('app.locale')))->first()->rtl == 1)
<html dir="rtl" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@else
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@endif
<head>
    <meta name="google-site-verification" content="Aov-R0zlWlGhqTEYcSMrqxl2__cxBdC4EN5PDjZzCv0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ getBaseURL() }}">
    <meta name="file-base-url" content="{{ getFileBaseURL() }}">
    <title>@yield('meta_title', get_setting('website_name').' | '.get_setting('site_motto'))</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="description" content="@yield('meta_description', get_setting('meta_description') )" />
    <meta name="keywords" content="@yield('meta_keywords', get_setting('meta_keywords') )">
    @yield('meta')
    @if(!isset($detailedProduct) && !isset($shop) && !isset($page))
    <!-- Schema.org markup for Google+ -->
    <meta itemprop="name" content="{{ config('app.name', 'Laravel') }}">
    <meta itemprop="description" content="{{ get_setting('meta_description') }}>
    <meta itemprop="image" content="{{ uploaded_asset(get_setting('meta_image')) }}">
    <!-- Twitter Card data -->
    <meta name="twitter:card" content="product">
    <meta name="twitter:site" content="@publisher_handle">
    <meta name="twitter:title" content="{{ config('app.name', 'Laravel') }}">
    <meta name="twitter:description" content="{{ get_setting('meta_description') }}">
    <meta name="twitter:creator" content="@author_handle">
    <meta name="twitter:image" content="{{ uploaded_asset(get_setting('meta_image')) }}">
    <!-- Open Graph data -->
    <meta property="og:title" content="{{ config('app.name', 'Laravel') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ route('home') }}" />
    <meta property="og:image" content="{{ uploaded_asset(get_setting('meta_image')) }}" />
    <meta property="og:description" content="{{ get_setting('meta_description') }}" />
    <meta property="og:site_name" content="{{ env('APP_NAME') }}" />
    <meta property="fb:app_id" content="{{ env('FACEBOOK_PIXEL_ID') }}">
    @endif

    <!-- Favicon -->
    <link rel="icon" href="{{ uploaded_asset(get_setting('site_icon')) }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ static_asset('assets/css/vendors.css') }}">
    @if(\App\Language::where('code', Session::get('locale', Config::get('app.locale')))->first()->rtl == 1)
    <link rel="stylesheet" href="{{ static_asset('assets/css/bootstrap-rtl.min.css') }}">
    @endif
    <link rel="stylesheet" href="{{ static_asset('assets/css/aiz-core.css') }}">
    <link rel="stylesheet" href="{{ static_asset('assets/css/custom-style.css') }}">
    <link rel="stylesheet" href="{{ static_asset('assets/css/aura-theme.css') }}">
    <script>
        var AIZ = AIZ || {};
    </script>
    <style>
        body{
            font-family: 'Open Sans', sans-serif;
            font-weight: 400;
        }
        :root{
            --primary: {{ get_setting('base_color', '#e62d04') }};
            --hov-primary: {{ get_setting('base_hov_color', '#c52907') }};
            --soft-primary: {{ hex2rgba(get_setting('base_color','#e62d04'),.15) }};
        }
    </style>
{{--//contact us page--}}
    <style>
        .contact {
            color: #000;
            overflow-x: hidden;
            height: 100%;
            background-image: url("https://i.imgur.com/GMmCQHC.png");
            background-repeat: no-repeat;
            background-size: 100% 100%
        }

        .card {
            padding: 30px 40px;
            margin-top: 60px;
            margin-bottom: 60px;
            border: none !important;
            box-shadow: 0 6px 12px 0 rgba(0, 0, 0, 0.2)
        }

        .blue-text {
            color: #00BCD4
        }

        .form-control-label {
            margin-bottom: 0
        }

        input,
        textarea,
        button {
            padding: 8px 15px;
            border-radius: 5px !important;
            margin: 5px 0px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            font-size: 12px !important;
            font-weight: 300
        }

        input:focus,
        textarea:focus {
            -moz-box-shadow: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            border: 1px solid #00BCD4;
            outline-width: 0;
            font-weight: 400
        }

        .btn-block {
            text-transform: uppercase;
            font-size: 15px !important;
            font-weight: 400;
            height: 43px;
            cursor: pointer
        }

        .btn-block:hover {
            color: #fff !important
        }
        button:focus {
            -moz-box-shadow: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            outline-width: 0
        }
    </style>
    @yield('css')

@if (\App\BusinessSetting::where('type', 'google_analytics')->first()->value == 1)
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ env('TRACKING_ID') }}"></script>

    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ env('TRACKING_ID') }}');
    </script>
@endif

@if (\App\BusinessSetting::where('type', 'facebook_pixel')->first()->value == 1)
    <!-- Facebook Pixel Code -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ env('FACEBOOK_PIXEL_ID') }}');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ env('FACEBOOK_PIXEL_ID') }}/&ev=PageView&noscript=1"/>
    </noscript>
    <!-- End Facebook Pixel Code -->
@endif



  <!-- For menu -->
    <style>
        .navbar{
            background-color: red !important;
            padding: 5px 0px;
        }

        .navbar-nav li:hover>ul.dropdown-menu{
            display: block ;
        }
        .dropdown-submenu{
            position: relative;
        }

        .dropdown-submenu>.dropdown-menu{
            top:0;
            margin-top: -5px;
            left: 100%;
        }

        .dropdown-menu>li>a:hover::after{
            text-decoration: underline;
            transform: rotate(-90deg);
        }

        ul.ruby-menu > li {
            display: block;
            /*line-height: 50px;*/
            padding: 0 10px 0 5px !important;
            color: #fff;
            text-decoration: none;
            font-family: 'Open Sans',sans-serif;
            font-weight: 700;
            text-transform: uppercase;
        }

        ul.ruby-menu > li >a {
            color: #fff !important;
        }

        .dropdown>ul>li>a{
            color: #fff;
            background-color: red;
        }

        .dropdown>ul>li>ul>li>a{
            color: #fff;
            background-color: red;
        }

        .dropdown>ul>li>ul>li>ul>li>a{
            color: #fff;
            background-color: red;
        }

        .dropdown>ul>li>a:hover{
            background-color: black;

        }

        .dropdown>ul>li>ul>li>a:hover{
            background-color: black;
        }

        .dropdown>ul>li>ul>li>ul>li>a:hover{
            background-color: black;
            /*background-color: #c04040;*/
        }

        body,html{
            scroll-behavior: smooth;
        }

    </style>

  <!-- for menu end -->

</head>
<body class="aura-body">

    <!-- aiz-main-wrapper -->
    <div class="aiz-main-wrapper d-flex flex-column">

        <!-- Header -->
        @if(Auth::check() && Auth::user()->user_type == 'customer' && (View::hasSection('customer_panel') || request()->routeIs('dashboard', 'profile', 'customer.settings', 'addresses.*', 'purchase_history.*', 'digital_purchase_history.*', 'wishlists.*', 'wallet.*', 'support_ticket.*', 'conversations.*', 'customer_refund_request', 'earnng_point_for_user', 'affiliate.*', 'customer_products.*')))
            @include('frontend.inc.customer_nav')
        @else
            @include('frontend.inc.nav')
        @endif

        @yield('content')

        @include('frontend.inc.footer')

    </div>

    <!-- Spotlight Search Modal -->
    <div id="aura-search-modal" class="d-none" style="position: fixed; inset: 0; z-index: 9999; background: rgba(20, 20, 20, 0.55); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); padding: 72px 16px 24px; overflow-y: auto;">
        <div id="aura-search-dialog" class="mx-auto bg-white shadow-lg" style="max-width: 640px; width: 100%; border-radius: 6px; overflow: hidden; border: 1px solid #e9e6df;">
            <form action="{{ route('search') }}" method="GET" class="m-0">
                <div class="d-flex align-items-center px-3 py-2" style="border-bottom: 1px solid #efece6; gap: 10px;">
                    <i class="las la-search fs-18" style="color: #888;"></i>
                    <input type="text"
                           class="form-control border-0 shadow-none px-0 fs-14 bg-transparent"
                           id="search"
                           name="q"
                           placeholder="{{ translate('Search garments, fibers, styles (e.g. trench, cashmere, wool)...') }}"
                           autocomplete="off"
                           style="height: 38px;">
                    <button type="button"
                            onclick="closeSearchModal()"
                            class="btn btn-sm bg-white text-uppercase fw-600"
                            style="font-size: 10px; letter-spacing: 0.08em; color: #666; border: 1px solid #e0ddd7; border-radius: 3px; padding: 3px 8px;">
                        ESC
                    </button>
                </div>
            </form>
            <div class="typed-search-box position-relative bg-white" style="max-height: 420px; overflow-y: auto;">
                <div class="search-preloader d-none py-4 text-center">
                    <div class="dot-loader"><div></div><div></div><div></div></div>
                </div>
                <div class="search-nothing d-none p-4 text-center fs-14 text-muted"></div>
                <div id="search-content" class="text-left"></div>
            </div>
        </div>
    </div>

    @if (get_setting('show_cookies_agreement') == 'on')
        <div class="aiz-cookie-alert shadow-xl">
            <div class="p-3 bg-dark rounded">
                <div class="text-white mb-3">
                    @php
                        echo get_setting('cookies_agreement_text');
                    @endphp
                </div>
                <button class="btn btn-primary aiz-cookie-accepet">
                    {{ translate('Ok. I Understood') }}
                </button>
            </div>
        </div>
    @endif

    @include('frontend.partials.modal')

    @guest
        @include('frontend.partials.otp_login_modal')
    @endguest

    @include('frontend.partials.cart_drawer')

    <div class="modal fade" id="addToCart">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-zoom product-modal" id="modal-size" role="document" style="max-width: 1140px; width: 95%;">
            <div class="modal-content position-relative">
                <div class="c-preloader text-center p-3">
                    <i class="las la-spinner la-spin la-3x"></i>
                </div>
                <button type="button" class="close absolute-top-right btn-icon close z-1" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la-2x">&times;</span>
                </button>
                <div id="addToCart-modal-body">
                </div>
            </div>
        </div>
    </div>

    @yield('modal')
    <!-- SCRIPTS -->
    <script src="{{ static_asset('assets/js/vendors.js') }}"></script>
    <script src="{{ static_asset('assets/js/aiz-core.js') }}"></script>
    @if (get_setting('facebook_chat') == 1)
        <script type="text/javascript">
            window.fbAsyncInit = function() {
                FB.init({
                  xfbml            : true,
                  version          : 'v3.3'
                });
              };

              (function(d, s, id) {
              var js, fjs = d.getElementsByTagName(s)[0];
              if (d.getElementById(id)) return;
              js = d.createElement(s); js.id = id;
              js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
              fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));
        </script>
        <div id="fb-root"></div>
        <!-- Your customer chat code -->
        <div class="fb-customerchat"
          attribution=setup_tool
          page_id="{{ env('FACEBOOK_PAGE_ID') }}">
        </div>
    @endif

    <script>
        @foreach (session('flash_notification', collect())->toArray() as $message)
            AIZ.plugins.notify('{{ $message['level'] }}', '{{ $message['message'] }}');
        @endforeach
    </script>


    <script>

        $(document).ready(function() {
            $('.category-nav-element').each(function(i, el) {
                $(el).on('mouseover', function(){
                    if(!$(el).find('.sub-cat-menu').hasClass('loaded')){
                        $.post('{{ route('category.elements') }}', {_token: AIZ.data.csrf, id:$(el).data('id')}, function(data){
                            $(el).find('.sub-cat-menu').addClass('loaded').html(data);
                        });
                    }
                });
            });
            if ($('#lang-change').length > 0) {
                $('#lang-change .dropdown-menu a').each(function() {
                    $(this).on('click', function(e){
                        e.preventDefault();
                        var $this = $(this);
                        var locale = $this.data('flag');
                        $.post('{{ route('language.change') }}',{_token: AIZ.data.csrf, locale:locale}, function(data){
                            location.reload();
                        });

                    });
                });
            }

            if ($('#currency-change').length > 0) {
                $('#currency-change .dropdown-menu a').each(function() {
                    $(this).on('click', function(e){
                        e.preventDefault();
                        var $this = $(this);
                        var currency_code = $this.data('currency');
                        $.post('{{ route('currency.change') }}',{_token: AIZ.data.csrf, currency_code:currency_code}, function(data){
                            location.reload();
                        });
                    });
                });
            }
        });

        function openSearchModal(){
            $('#aura-search-modal').removeClass('d-none');
            $('body').addClass('overflow-hidden');
            setTimeout(function(){
                $('#search').trigger('focus');
            }, 50);
            if($('#search-content').children().length === 0){
                search();
            }
        }

        function closeSearchModal(){
            $('#aura-search-modal').addClass('d-none');
            $('body').removeClass('overflow-hidden typed-search-box-shown');
        }

        $('#aura-search-modal').on('click', function(e){
            if(e.target === this){
                closeSearchModal();
            }
        });

        $(document).on('keydown', function(e){
            if(e.key === 'Escape' && !$('#aura-search-modal').hasClass('d-none')){
                closeSearchModal();
            }
        });

        var searchTimer = null;
        $('#search').on('keyup', function(){
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function(){
                search();
            }, 180);
        });

        function search(){
            var searchKey = ($('#search').val() || '').trim();
            $('body').addClass("typed-search-box-shown");
            $('.typed-search-box').removeClass('d-none');
            $('.search-preloader').removeClass('d-none');

            $.post('{{ route('search.ajax') }}', { _token: AIZ.data.csrf, search: searchKey }, function(data){
                if(data == '0'){
                    $('#search-content').html(null);
                    $('.typed-search-box .search-nothing').removeClass('d-none').html('Sorry, nothing found for <strong>"'+ $('<div>').text(searchKey).html() +'"</strong>');
                }
                else{
                    $('.typed-search-box .search-nothing').addClass('d-none').html(null);
                    $('#search-content').html(data);
                }
                $('.search-preloader').addClass('d-none');
            });
        }

        function syncCartBadges(count) {
            if (count !== undefined && count !== null && count !== '') {
                var numericCount = parseInt(count, 10) || 0;
                $('#floating-cart-count').text(numericCount).toggleClass('d-none', numericCount <= 0);
                $('#cart_items_sidenav').text(numericCount);
            }
        }

        function updateNavCart(){
            $.post('{{ route('cart.nav_cart') }}', {_token: AIZ.data.csrf }, function(data){
                $('#cart_items').html(data);
                var navCount = $.trim($('#cart_items .badge').first().text());
                if (navCount !== '') {
                    syncCartBadges(navCount);
                }
            });
        }

        function removeFromCart(key){
            $.post('{{ route('cart.removeFromCart') }}', {_token: AIZ.data.csrf, key:key}, function(data){
                updateNavCart();
                $('#cart-summary').html(data);
                AIZ.plugins.notify('success', 'Item has been removed from cart');
                $('#cart_items_sidenav').html(parseInt($('#cart_items_sidenav').html())-1);
            });
        }

        function addToCompare(id){
            $.post('{{ route('compare.addToCompare') }}', {_token: AIZ.data.csrf, id:id}, function(data){
                $('#compare').html(data);
                AIZ.plugins.notify('success', "{{ translate('Item has been added to compare list') }}");
                $('#compare_items_sidenav').html(parseInt($('#compare_items_sidenav').html())+1);
            });
        }

        function addToWishList(id){
            @if (Auth::check() && (Auth::user()->user_type == 'customer' || Auth::user()->user_type == 'seller'))
                $.post('{{ route('wishlists.store') }}', {_token: AIZ.data.csrf, id:id}, function(data){
                    if(data != 0){
                        $('#wishlist').html(data);
                        AIZ.plugins.notify('success', "{{ translate('Item has been added to wishlist') }}");
                    }
                    else{
                        AIZ.plugins.notify('warning', "{{ translate('Please login first') }}");
                    }
                });
            @else
                AIZ.plugins.notify('warning',"{{ translate('Please login first') }}");
            @endif
        }

        function showAddToCartModal(id){
            if(!$('#modal-size').hasClass('modal-xl')){
                $('#modal-size').removeClass('modal-lg').addClass('modal-xl');
            }
            $('#addToCart-modal-body').html(null);
            $('#addToCart').modal();
            $('.c-preloader').show();
            $.post('{{ route('cart.showCartModal') }}', {_token: AIZ.data.csrf, id:id}, function(data){
                $('.c-preloader').hide();
                $('#addToCart-modal-body').html(data);
                AIZ.plugins.slickCarousel();
                AIZ.plugins.zoom();
                AIZ.extra.plusMinus();
                getVariantPrice();
            });
        }

        $('#option-choice-form input').on('change', function(){
            getVariantPrice();
        });

        function getVariantPrice(){
            if($('#option-choice-form input[name=quantity]').val() > 0 && checkAddToCartValidity()){
                $.ajax({
                   type:"POST",
                   url: '{{ route('products.variant_price') }}',
                   data: $('#option-choice-form').serializeArray(),
                   success: function(data){
                       $('#option-choice-form #chosen_price_div').removeClass('d-none');
                       $('#option-choice-form #chosen_price_div #chosen_price').html(data.price);
                       $('#available-quantity').html(data.quantity);
                       $('.input-number').prop('max', data.quantity);
                       //console.log(data.quantity);
                       if(parseInt(data.quantity) < 1 && data.digital  == 0){
                           $('.buy-now').hide();
                           $('.add-to-cart').hide();
                       }
                       else{
                           $('.buy-now').show();
                           $('.add-to-cart').show();
                       }
                   }
               });
            }
        }

        function checkAddToCartValidity(){
            var names = {};
            $('#option-choice-form input:radio').each(function() { // find unique names
                  names[$(this).attr('name')] = true;
            });
            var count = 0;
            $.each(names, function() { // then count them
                  count++;
            });

            if($('#option-choice-form input:radio:checked').length == count){
                return true;
            }

            return false;
        }

        function addToCart(){
            if(checkAddToCartValidity()) {
                $.ajax({
                   type:"POST",
                   url: '{{ route('cart.addToCart') }}',
                   data: $('#option-choice-form').serializeArray(),
                   success: function(data){
                       updateNavCart();
                       if (data.status == 1) {
                           $('#addToCart').modal('hide');
                           if (data.cart_count !== undefined) {
                               syncCartBadges(data.cart_count);
                           }
                           if (data.drawer_html !== undefined) {
                               $('#cart-drawer-body').html(data.drawer_html);
                           }
                           openCartDrawer();
                           AIZ.plugins.notify('success', "{{ translate('Item added to cart!') }}");
                       } else {
                           $('#addToCart').modal('show');
                           $('#addToCart-modal-body').html(null);
                           $('.c-preloader').hide();
                           $('#modal-size').removeClass('modal-lg');
                           $('#addToCart-modal-body').html(data.view);
                       }
                   }
               });
            }
            else{
                AIZ.plugins.notify('warning', 'Please choose all the options');
            }
        }

        function openCartDrawer() {
            $('#cart-sidebar-backdrop').addClass('open');
            $('#cart-sidebar-drawer').addClass('open').attr('aria-hidden', 'false');
        }

        function closeCartDrawer() {
            $('#cart-sidebar-backdrop').removeClass('open');
            $('#cart-sidebar-drawer').removeClass('open').attr('aria-hidden', 'true');
        }

        function applyDrawerResponse(data) {
            if (data.cart_count !== undefined) {
                syncCartBadges(data.cart_count);
            }
            if (data.drawer_html !== undefined) {
                $('#cart-drawer-body').html(data.drawer_html);
            }
            updateNavCart();
        }

        function cartDrawerUpdateSize(key, size) {
            $.post('{{ route('cart.updateSize') }}', {
                _token: AIZ.data.csrf,
                key: key,
                size: size
            }, function (data) {
                applyDrawerResponse(data);
                AIZ.plugins.notify('success', "{{ translate('Size updated') }}");
            });
        }

        function cartDrawerUpdateQty(key, qty) {
            $.post('{{ route('cart.updateQuantity') }}', {
                _token: AIZ.data.csrf,
                key: key,
                quantity: qty,
                from: 'drawer'
            }, function (data) {
                applyDrawerResponse(data);
            });
        }

        function cartDrawerRemove(key) {
            $.post('{{ route('cart.removeFromCart') }}', {
                _token: AIZ.data.csrf,
                key: key,
                from: 'drawer'
            }, function (data) {
                applyDrawerResponse(data);
            });
        }

        function openChooseSizeModal(productId, color) {
            $('#chooseSizeModalDialog').removeClass('modal-lg');
            $('#choose-size-modal-content').html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div></div>');
            $('#chooseSizeModal').modal('show');
            $.post('{{ route('cart.chooseSizeModal') }}', {
                _token: AIZ.data.csrf,
                id: productId,
                color: color || ''
            }, function (html) {
                $('#choose-size-modal-content').html(html);
            });
        }

        function csmToggleSizeGuide() {
            var $dialog = $('#chooseSizeModalDialog');
            var $leftCol = $('#csm-left-col');
            var $chartCol = $('#csm-chart-col');
            if (!$chartCol.length) return;

            var isHidden = $chartCol.hasClass('d-none');
            if (isHidden) {
                $dialog.addClass('modal-lg');
                $leftCol.removeClass('col-12').addClass('col-md-5');
                $chartCol.removeClass('d-none');
            } else {
                $dialog.removeClass('modal-lg');
                $leftCol.removeClass('col-md-5').addClass('col-12');
                $chartCol.addClass('d-none');
            }
        }

        function csmSwitchChartUnit(unit, btn) {
            $('#csm-chart-col .csm-unit-btn').removeClass('active');
            $(btn).addClass('active');
            $('#csm-chart-col .csm-cell').each(function () {
                var val = $(this).data(unit);
                $(this).text(val !== undefined ? val : '');
            });
        }

        function csmStepQty(delta) {
            var $inp = $('#csm-qty-input');
            var val = parseInt($inp.val() || 1, 10) + delta;
            if (val < 1) val = 1;
            if (val > 10) val = 10;
            $inp.val(val);
        }

        function csmSubmitAddToCart(sizeAttrId) {
            var $form = $('#csm-add-form');
            var selectedSize = $form.find('input[name="csm_size"]:checked').val() || '';
            var payload = {
                _token: AIZ.data.csrf,
                id: $form.find('input[name="id"]').val(),
                quantity: $('#csm-qty-input').val() || 1
            };
            var colorVal = $form.find('input[name="color"]').val();
            if (colorVal) {
                payload.color = colorVal;
            }
            if (selectedSize) {
                if (sizeAttrId) {
                    payload['attribute_id_' + sizeAttrId] = selectedSize;
                } else {
                    payload.selected_size = selectedSize;
                }
            }
            $.post('{{ route('cart.addToCart') }}', payload, function (data) {
                if (data.status == 1) {
                    $('#chooseSizeModal').modal('hide');
                    applyDrawerResponse(data);
                    openCartDrawer();
                    AIZ.plugins.notify('success', "{{ translate('Item added to cart!') }}");
                } else {
                    AIZ.plugins.notify('warning', "{{ translate('Out of stock or minimum quantity not met') }}");
                }
            });
        }

        function buyNow(){
            if(checkAddToCartValidity()) {
                $('#addToCart-modal-body').html(null);
                $('#addToCart').modal();
                $('.c-preloader').show();
                $.ajax({
                   type:"POST",
                   url: '{{ route('cart.addToCart') }}',
                   data: $('#option-choice-form').serializeArray(),
                   success: function(data){
                       if(data.status == 1){
                            updateNavCart();
                            $('#cart_items_sidenav').html(parseInt($('#cart_items_sidenav').html())+1);
                            window.location.replace("{{ route('cart') }}");
                       }
                       else{
                            $('#addToCart-modal-body').html(null);
                            $('.c-preloader').hide();
                            $('#modal-size').removeClass('modal-lg');
                            $('#addToCart-modal-body').html(data.view);
                       }
                   }
               });
            }
            else{
                AIZ.plugins.notify('warning', 'Please choose all the options');
            }
        }

        function show_purchase_history_details(order_id)
        {
            $('#order-details-modal-body').html(null);

            if(!$('#modal-size').hasClass('modal-lg')){
                $('#modal-size').addClass('modal-lg');
            }

            $.post('{{ route('purchase_history.details') }}', { _token : AIZ.data.csrf, order_id : order_id}, function(data){
                $('#order-details-modal-body').html(data);
                $('#order_details').modal();
                $('.c-preloader').hide();
            });
        }

        function show_order_details(order_id)
        {
            $('#order-details-modal-body').html(null);

            if(!$('#modal-size').hasClass('modal-lg')){
                $('#modal-size').addClass('modal-lg');
            }

            $.post('{{ route('orders.details') }}', { _token : AIZ.data.csrf, order_id : order_id}, function(data){
                $('#order-details-modal-body').html(data);
                $('#order_details').modal();
                $('.c-preloader').hide();
            });
        }

        function cartQuantityInitialize(){
            $('.btn-number').click(function(e) {
                e.preventDefault();

                fieldName = $(this).attr('data-field');
                type = $(this).attr('data-type');
                var input = $("input[name='" + fieldName + "']");
                var currentVal = parseInt(input.val());

                if (!isNaN(currentVal)) {
                    if (type == 'minus') {

                        if (currentVal > input.attr('min')) {
                            input.val(currentVal - 1).change();
                        }
                        if (parseInt(input.val()) == input.attr('min')) {
                            $(this).attr('disabled', true);
                        }

                    } else if (type == 'plus') {

                        if (currentVal < input.attr('max')) {
                            input.val(currentVal + 1).change();
                        }
                        if (parseInt(input.val()) == input.attr('max')) {
                            $(this).attr('disabled', true);
                        }

                    }
                } else {
                    input.val(0);
                }
            });

            $('.input-number').focusin(function() {
                $(this).data('oldValue', $(this).val());
            });

            $('.input-number').change(function() {

                minValue = parseInt($(this).attr('min'));
                maxValue = parseInt($(this).attr('max'));
                valueCurrent = parseInt($(this).val());

                name = $(this).attr('name');
                if (valueCurrent >= minValue) {
                    $(".btn-number[data-type='minus'][data-field='" + name + "']").removeAttr('disabled')
                } else {
                    alert('Sorry, the minimum value was reached');
                    $(this).val($(this).data('oldValue'));
                }
                if (valueCurrent <= maxValue) {
                    $(".btn-number[data-type='plus'][data-field='" + name + "']").removeAttr('disabled')
                } else {
                    alert('Sorry, the maximum value was reached');
                    $(this).val($(this).data('oldValue'));
                }


            });
            $(".input-number").keydown(function(e) {
                // Allow: backspace, delete, tab, escape, enter and .
                if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 190]) !== -1 ||
                    // Allow: Ctrl+A
                    (e.keyCode == 65 && e.ctrlKey === true) ||
                    // Allow: home, end, left, right
                    (e.keyCode >= 35 && e.keyCode <= 39)) {
                    // let it happen, don't do anything
                    return;
                }
                // Ensure that it is a number and stop the keypress
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                    e.preventDefault();
                }
            });
        }

         function imageInputInitialize(){
             $('.custom-input-file').each(function() {
                 var $input = $(this),
                     $label = $input.next('label'),
                     labelVal = $label.html();

                 $input.on('change', function(e) {
                     var fileName = '';

                     if (this.files && this.files.length > 1)
                         fileName = (this.getAttribute('data-multiple-caption') || '').replace('{count}', this.files.length);
                     else if (e.target.value)
                         fileName = e.target.value.split('\\').pop();

                     if (fileName)
                         $label.find('span').html(fileName);
                     else
                         $label.html(labelVal);
                 });

                 // Firefox bug fix
                 $input
                     .on('focus', function() {
                         $input.addClass('has-focus');
                     })
                     .on('blur', function() {
                         $input.removeClass('has-focus');
                     });
             });
         }

    </script>

    @yield('script')


    <script>


        function abc()
        {
            // window.location.href = "http://localhost/ac_real_com_no_change/";
            $('#flash_deal').load();
        }
    </script>
 <!-- For menu -->


        <script>
        $(document).ready(function(){
        var scroll_pos = 0;
        $(document).scroll(function() {
            scroll_pos = $(this).scrollTop();
            if(scroll_pos > 100) {
                $('.hvr-reveal').css('display', 'none');
               $('.header-bottom').addClass('header-opacity');
               $('.header').css('background','transparent');
               $('.childmenuwidth').addClass('menu-opacity');
               /*  $('.header-bottom').css('color','#fff');
                $('.head-bottom').css('background','#000');
                $('.head-bottom').css('color','#fff');
                $('.home-clr').css('color','#fff'); */
            } else {
                $('.hvr-reveal').css('display', 'block');
               $('.header-bottom').removeClass('header-opacity');
               $('.childmenuwidth').removeClass('menu-opacity');
               $('.header').css('background','#fff');
               /*  $('.header-bottom').css('color','#000');
                $('.head-bottom').css('background','#fff');
                $('.head-bottom').css('color','#000');
                $('.home-clr').css('color','#000'); */
            }
        });
    });
    jQuery(function($) {
  // Add en remove class on menu item hover
  $('.big-nav > ul > li').mouseover(function(){
    $(this).addClass('show').siblings().removeClass('show');
  });

  // Get the minimum height the big-nav elemtn
  var min_height = 10;
  $('.big-nav > ul > li > ul').each(function(){
    var this_height = $(this).outerHeight();
    if (this_height > min_height) min_height = this_height;
  });

});

$(".mainnav div").click(function() {
  $("ul").slideToggle();
  $(".mainnav .on").toggleClass("on");
});
$(".hasDD").click(function(e) {
  $(this)
    .find("> ul")
    .slideToggle();
  $(this)
    .find("> ul li")
    .removeClass("on");
  $(this).toggleClass("on");
  e.stopPropagation();
});

/*
// Import the functions you need from the SDKs you need

import { initializeApp } from "firebase/app";

import { getAnalytics } from "firebase/analytics";

// TODO: Add SDKs for Firebase products that you want to use

// https://firebase.google.com/docs/web/setup#available-libraries


// Your web app's Firebase configuration

// For Firebase JS SDK v7.20.0 and later, measurementId is optional

const firebaseConfig = {

apiKey: "AIzaSyAJyGiUp2kaZVNNiEeXTw9FIle1TpymvoM",

authDomain: "rangs-15783.firebaseapp.com",

projectId: "rangs-15783",

storageBucket: "rangs-15783.appspot.com",

messagingSenderId: "1024593985964",

appId: "1:1024593985964:web:5a792d2fc23da576ad3a09",

measurementId: "G-84Q9HP7X57"

};



// Initialize Firebase

const app = initializeApp(firebaseConfig);

const analytics = getAnalytics(app);  */



    </script>


</body>
</html>
