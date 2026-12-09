<style>
    .customer-panel-navbar {
        background: #ffffff;
        border-bottom: 1px solid #eaecf0;
        position: sticky;
        top: 0;
        z-index: 1020;
        font-family: 'Inter', 'Open Sans', sans-serif;
    }
    .customer-panel-navbar .cp-nav-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 68px;
        gap: 16px;
    }
    .customer-panel-navbar .cp-nav-links {
        display: flex;
        align-items: center;
        gap: 24px;
        list-style: none;
        margin: 0;
        padding: 0;
        flex-wrap: wrap;
    }
    .customer-panel-navbar .cp-nav-link {
        color: #475467;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        padding: 6px 2px;
        transition: color 0.15s ease;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .customer-panel-navbar .cp-nav-link:hover,
    .customer-panel-navbar .cp-nav-link.active {
        color: #101828;
        font-weight: 600;
    }
    .customer-panel-navbar .cp-nav-link.cp-shop-link {
        color: #e62d04;
        font-weight: 600;
    }
    .customer-panel-navbar .cp-nav-link.cp-shop-link:hover {
        color: #c52907;
    }
    .customer-panel-navbar .cp-user-trigger {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: transparent;
        border: none !important;
        padding: 4px 8px !important;
        margin: 0 !important;
        cursor: pointer;
        color: #101828;
        font-size: 14px !important;
        font-weight: 500;
        border-radius: 999px !important;
    }
    .customer-panel-navbar .cp-user-trigger:hover {
        background: #f9fafb;
    }
    .customer-panel-navbar .cp-avatar-circle {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #111827;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        overflow: hidden;
        flex-shrink: 0;
    }
    .customer-panel-navbar .cp-avatar-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .customer-panel-navbar .cp-dropdown-menu {
        min-width: 210px;
        border: 1px solid #eaecf0;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(16, 24, 40, 0.08);
        padding: 8px;
        margin-top: 8px;
    }
    .customer-panel-navbar .cp-dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        font-size: 14px;
        color: #344054;
        border-radius: 6px;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .customer-panel-navbar .cp-dropdown-item:hover {
        background-color: #f9fafb;
        color: #101828;
    }
    .customer-panel-navbar .cp-dropdown-item i {
        font-size: 16px;
        color: #667085;
    }
    .customer-panel-navbar .cp-dropdown-divider {
        height: 1px;
        background: #eaecf0;
        margin: 6px 0;
    }

    /* Clean reset for cards inside customer panel pages (overrides global app.blade.php .card rule) */
    .cp-page-section {
        background: #f8f9fb;
        min-height: calc(100vh - 140px);
        padding: 32px 0 56px;
        font-family: 'Inter', 'Open Sans', sans-serif;
    }
    .cp-page-section .card {
        padding: 0;
        margin-top: 0;
        margin-bottom: 20px;
        border: 1px solid #eaecf0 !important;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.04);
        background: #ffffff;
    }
    .cp-page-title {
        font-size: 24px;
        font-weight: 700;
        color: #101828;
        margin-bottom: 4px;
        letter-spacing: -0.01em;
    }
    .cp-page-subtitle {
        font-size: 14px;
        color: #667085;
        margin-bottom: 0;
    }
    .cp-btn-dark {
        background: #1f242d;
        color: #ffffff !important;
        border: 1px solid #1f242d !important;
        border-radius: 8px !important;
        padding: 10px 18px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none !important;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .cp-btn-dark:hover {
        background: #101828;
        color: #ffffff !important;
    }
    .cp-btn-light {
        background: #f9fafb;
        color: #344054 !important;
        border: 1px solid #eaecf0 !important;
        border-radius: 8px !important;
        padding: 7px 12px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .cp-btn-light:hover {
        background: #f2f4f7;
        color: #101828 !important;
    }
</style>

@php
    $user = Auth::user();
    $nameParts = preg_split('/\s+/', trim($user->name));
    $firstName = $nameParts[0] ?? $user->name;
    $initials = strtoupper(substr($user->name, 0, 1));

    $delivery_viewed = \App\Order::where('user_id', $user->id)->where('delivery_viewed', 0)->count();
    $payment_status_viewed = \App\Order::where('user_id', $user->id)->where('payment_status_viewed', 0)->count();
    $refund_request_addon = \App\Addon::where('unique_identifier', 'refund_request')->first();
    $club_point_addon = \App\Addon::where('unique_identifier', 'club_point')->first();
    $affiliate_addon = \App\Addon::where('unique_identifier', 'affiliate_system')->first();
    $support_ticket_count = \DB::table('tickets')->where('client_viewed', 0)->where('user_id', $user->id)->count();
@endphp

<header class="customer-panel-navbar">
    <div class="container">
        <div class="cp-nav-inner">
            <!-- Left: Brand Logo (unchanged) + Mobile Toggle -->
            <div class="d-flex align-items-center" style="gap: 12px;">
                <button class="btn btn-sm p-1 d-lg-none border-0 bg-transparent" type="button" data-toggle="collapse" data-target="#cpMobileMenu" aria-expanded="false">
                    <i class="las la-bars fs-22 text-dark"></i>
                </button>
                <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center">
                    @php $header_logo = get_setting('header_logo'); @endphp
                    @if($header_logo != null)
                        <img src="{{ uploaded_asset($header_logo) }}"
                             alt="{{ env('APP_NAME') }}"
                             class="mw-100 h-30px h-md-35px"
                             style="transform: scale(2); transform-origin: left center;">
                    @else
                        <span class="aura-brand-wordmark">AURA</span>
                    @endif
                </a>
            </div>

            <!-- Center: Customer Panel Navigation Links -->
            <nav class="d-none d-lg-flex align-items-center">
                <ul class="cp-nav-links">
                    <li>
                        <a href="{{ route('dashboard') }}" class="cp-nav-link {{ areActiveRoutes(['dashboard']) ? 'active' : '' }}">
                            {{ translate('Dashboard') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('purchase_history.index') }}" class="cp-nav-link {{ areActiveRoutes(['purchase_history.index']) ? 'active' : '' }}">
                            {{ translate('Orders') }}
                            @if($delivery_viewed > 0 || $payment_status_viewed > 0)
                                <span class="badge badge-inline badge-success">{{ translate('New') }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('addresses.index') }}" class="cp-nav-link {{ areActiveRoutes(['addresses.index']) ? 'active' : '' }}">
                            {{ translate('Addresses') }}
                        </a>
                    </li>
                    {{--
                    <li>
                        <a href="{{ route('digital_purchase_history.index') }}" class="cp-nav-link {{ areActiveRoutes(['digital_purchase_history.index']) ? 'active' : '' }}">
                            {{ translate('Downloads') }}
                        </a>
                    </li>
                    --}}
                    @if ($refund_request_addon != null && $refund_request_addon->activated == 1)
                        <li>
                            <a href="{{ route('customer_refund_request') }}" class="cp-nav-link {{ areActiveRoutes(['customer_refund_request']) ? 'active' : '' }}">
                                {{ translate('Sent Refund Request') }}
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('wishlists.index') }}" class="cp-nav-link {{ areActiveRoutes(['wishlists.index']) ? 'active' : '' }}">
                            {{ translate('Wishlist') }}
                        </a>
                    </li>
                    @if(\App\BusinessSetting::where('type', 'classified_product')->first()->value == 1)
                        <li>
                            <a href="{{ route('customer_products.index') }}" class="cp-nav-link {{ areActiveRoutes(['customer_products.index', 'customer_products.create', 'customer_products.edit']) ? 'active' : '' }}">
                                {{ translate('Classified Products') }}
                            </a>
                        </li>
                    @endif
                    @if (\App\BusinessSetting::where('type', 'conversation_system')->first()->value == 1)
                        @php
                            $conversation = \App\Conversation::where('sender_id', $user->id)->where('sender_viewed', 0)->get();
                        @endphp
                        <li>
                            <a href="{{ route('conversations.index') }}" class="cp-nav-link {{ areActiveRoutes(['conversations.index', 'conversations.show']) ? 'active' : '' }}">
                                {{ translate('Conversations') }}
                                @if (count($conversation) > 0)
                                    <span class="badge badge-success">({{ count($conversation) }})</span>
                                @endif
                            </a>
                        </li>
                    @endif
                    @if (\App\BusinessSetting::where('type', 'wallet_system')->first()->value == 1)
                        <li>
                            <a href="{{ route('wallet.index') }}" class="cp-nav-link {{ areActiveRoutes(['wallet.index']) ? 'active' : '' }}">
                                {{ translate('My Wallet') }}
                            </a>
                        </li>
                    @endif
                    @if ($club_point_addon != null && $club_point_addon->activated == 1)
                        <li>
                            <a href="{{ route('earnng_point_for_user') }}" class="cp-nav-link {{ areActiveRoutes(['earnng_point_for_user']) ? 'active' : '' }}">
                                {{ translate('Earning Points') }}
                            </a>
                        </li>
                    @endif
                    @if ($affiliate_addon != null && $affiliate_addon->activated && $user->affiliate_user != null && $user->affiliate_user->status)
                        <li>
                            <a href="{{ route('affiliate.user.index') }}" class="cp-nav-link {{ areActiveRoutes(['affiliate.user.index', 'affiliate.payment_settings']) ? 'active' : '' }}">
                                {{ translate('Affiliate System') }}
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('support_ticket.index') }}" class="cp-nav-link {{ areActiveRoutes(['support_ticket.index', 'support_ticket.show']) ? 'active' : '' }}">
                            {{ translate('Support Ticket') }}
                            @if($support_ticket_count > 0)
                                <span class="badge badge-inline badge-success">{{ $support_ticket_count }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}" class="cp-nav-link cp-shop-link">
                            {{ translate('Go to Shop') }}
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Right: User Dropdown -->
            <div class="dropdown">
                <button class="cp-user-trigger dropdown-toggle" type="button" id="cpUserMenuDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="cp-avatar-circle">
                        @if ($user->avatar_original != null)
                            <img src="{{ uploaded_asset($user->avatar_original) }}" alt="{{ $user->name }}">
                        @else
                            {{ $initials }}
                        @endif
                    </span>
                    <span class="d-none d-sm-inline">{{ $firstName }}</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right cp-dropdown-menu" aria-labelledby="cpUserMenuDropdown">
                    <a href="{{ route('profile') }}" class="cp-dropdown-item">
                        <i class="las la-user"></i>
                        <span>{{ translate('My Profile') }}</span>
                    </a>
                    <a href="{{ route('customer.settings') }}" class="cp-dropdown-item">
                        <i class="las la-cog"></i>
                        <span>{{ translate('Settings') }}</span>
                    </a>
                    <a href="{{ route('purchase_history.index') }}" class="cp-dropdown-item">
                        <i class="las la-truck"></i>
                        <span>{{ translate('Track Order') }}</span>
                    </a>
                    <div class="cp-dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="cp-dropdown-item">
                        <i class="las la-sign-out-alt"></i>
                        <span>{{ translate('Logout') }}</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Collapsible Menu -->
        <div class="collapse d-lg-none pb-3" id="cpMobileMenu">
            <ul class="list-unstyled mb-0 pt-2 border-top" style="border-color: #eaecf0 !important;">
                <li><a href="{{ route('dashboard') }}" class="cp-nav-link py-2 d-block {{ areActiveRoutes(['dashboard']) ? 'active' : '' }}">{{ translate('Dashboard') }}</a></li>
                <li><a href="{{ route('purchase_history.index') }}" class="cp-nav-link py-2 d-block {{ areActiveRoutes(['purchase_history.index']) ? 'active' : '' }}">{{ translate('Orders') }}</a></li>
                <li><a href="{{ route('addresses.index') }}" class="cp-nav-link py-2 d-block {{ areActiveRoutes(['addresses.index']) ? 'active' : '' }}">{{ translate('Addresses') }}</a></li>
                {{-- <li><a href="{{ route('digital_purchase_history.index') }}" class="cp-nav-link py-2 d-block">{{ translate('Downloads') }}</a></li> --}}
                @if ($refund_request_addon != null && $refund_request_addon->activated == 1)
                    <li><a href="{{ route('customer_refund_request') }}" class="cp-nav-link py-2 d-block">{{ translate('Sent Refund Request') }}</a></li>
                @endif
                <li><a href="{{ route('wishlists.index') }}" class="cp-nav-link py-2 d-block">{{ translate('Wishlist') }}</a></li>
                @if(\App\BusinessSetting::where('type', 'classified_product')->first()->value == 1)
                    <li><a href="{{ route('customer_products.index') }}" class="cp-nav-link py-2 d-block">{{ translate('Classified Products') }}</a></li>
                @endif
                @if (\App\BusinessSetting::where('type', 'conversation_system')->first()->value == 1)
                    <li><a href="{{ route('conversations.index') }}" class="cp-nav-link py-2 d-block">{{ translate('Conversations') }}</a></li>
                @endif
                @if (\App\BusinessSetting::where('type', 'wallet_system')->first()->value == 1)
                    <li><a href="{{ route('wallet.index') }}" class="cp-nav-link py-2 d-block">{{ translate('My Wallet') }}</a></li>
                @endif
                @if ($club_point_addon != null && $club_point_addon->activated == 1)
                    <li><a href="{{ route('earnng_point_for_user') }}" class="cp-nav-link py-2 d-block">{{ translate('Earning Points') }}</a></li>
                @endif
                @if ($affiliate_addon != null && $affiliate_addon->activated && $user->affiliate_user != null && $user->affiliate_user->status)
                    <li><a href="{{ route('affiliate.user.index') }}" class="cp-nav-link py-2 d-block">{{ translate('Affiliate System') }}</a></li>
                @endif
                <li><a href="{{ route('support_ticket.index') }}" class="cp-nav-link py-2 d-block">{{ translate('Support Ticket') }}</a></li>
                <li><a href="{{ route('home') }}" class="cp-nav-link cp-shop-link py-2 d-block">{{ translate('Go to Shop') }}</a></li>
            </ul>
        </div>
    </div>
</header>
