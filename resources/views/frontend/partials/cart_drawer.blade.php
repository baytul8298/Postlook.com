@php
    $floatingCartCount = Session::has('cart') ? count(Session::get('cart')) : 0;
@endphp

<style>
    /* Floating Right-Side Cart Button (3rd image) */
    .floating-cart-trigger {
        position: fixed;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        z-index: 1030;
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        user-select: none;
    }
    .floating-cart-icon-box {
        width: 48px;
        height: 46px;
        background: #000000;
        color: #fff;
        border-radius: 6px 0 0 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: -2px 2px 8px rgba(0, 0, 0, 0.18);
        transition: background 0.15s ease;
    }
    .floating-cart-trigger:hover .floating-cart-icon-box {
        background: #222222;
    }
    .floating-cart-badge {
        margin-top: 5px;
        min-width: 24px;
        height: 24px;
        padding: 0 6px;
        background: #007bff;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
    }

    /* Right Sidebar Cart Drawer (1st image) */
    .cd-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1045;
        display: none;
    }
    .cd-backdrop.open {
        display: block;
    }
    .cd-drawer {
        position: fixed;
        top: 0;
        right: -400px;
        width: 370px;
        max-width: 100vw;
        height: 100vh;
        background: #f5f5f3;
        z-index: 1050;
        display: flex;
        flex-direction: column;
        box-shadow: -4px 0 20px rgba(0, 0, 0, 0.18);
        transition: right 0.25s ease;
    }
    .cd-drawer.open {
        right: 0;
    }
    .cd-drawer-header {
        background: #232a34;
        color: #fff;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex-shrink: 0;
    }
    .cd-close-btn {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        color: #ffffff;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        margin: 0 !important;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
    }
    .cd-close-btn:hover {
        background: #e74c3c;
        border-color: #e74c3c !important;
        color: #ffffff;
        transform: translateY(-50%) scale(1.06);
    }
    .cd-drawer-body {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #f5f5f3;
    }
    .cd-items-scroll {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 12px 14px;
        background: #f5f5f3;
        scrollbar-width: thin;
        scrollbar-color: rgba(0, 0, 0, 0.18) transparent;
    }
    .cd-items-scroll::-webkit-scrollbar {
        width: 3px;
    }
    .cd-items-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    .cd-items-scroll::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.18);
        border-radius: 999px;
    }
    .cd-items-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 0, 0, 0.32);
    }
    .cd-item-card {
        background: #ffffff;
        border: 1px solid #eaeaea;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 12px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
    }
    .cd-item-card:last-child {
        margin-bottom: 0;
    }
    .cd-meta-table td {
        border-top: 1px solid #f1f1f1 !important;
        padding: 6px 4px !important;
        font-size: 13px;
    }
    .cd-select {
        width: 140px;
        background-color: #f6f6f6;
        border: 1px solid #e5e5e5;
        font-size: 13px;
        font-weight: 600;
        height: 30px;
        padding: 2px 8px;
    }
    .cd-drawer-footer {
        display: flex;
        border-top: 1px solid #e5e5e5;
        flex-shrink: 0;
        background: #fff;
    }
    .cd-footer-total {
        width: 50%;
        padding: 10px 14px;
        text-align: center;
        background: #fff;
    }
    .cd-footer-checkout {
        width: 50%;
        background: #1fb878;
        color: #fff !important;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        transition: background 0.15s ease;
    }
    .cd-footer-checkout:hover {
        background: #179e65;
    }
    .cd-footer-checkout.disabled {
        pointer-events: none;
        opacity: 0.6;
    }
</style>

<!-- Floating Cart Trigger -->
<div class="floating-cart-trigger" onclick="openCartDrawer()" title="{{ translate('Open Cart') }}">
    <div class="floating-cart-icon-box">
        <i class="las la-shopping-cart fs-24"></i>
    </div>
    <div class="floating-cart-badge{{ $floatingCartCount > 0 ? '' : ' d-none' }}" id="floating-cart-count">{{ $floatingCartCount }}</div>
</div>

<!-- Backdrop + Right Sidebar Cart Drawer -->
<div class="cd-backdrop" id="cart-sidebar-backdrop" onclick="closeCartDrawer()"></div>
<aside class="cd-drawer" id="cart-sidebar-drawer" aria-hidden="true">
    <div class="cd-drawer-header">
        <button type="button" class="cd-close-btn" onclick="closeCartDrawer()" aria-label="Close">&times;</button>
        <span class="fs-15 fw-600 text-uppercase" style="letter-spacing: 0.08em;">{{ translate('CART') }}</span>
    </div>
    <div class="cd-drawer-body" id="cart-drawer-body">
        @include('frontend.partials.cart_drawer_items')
    </div>
</aside>

<!-- Centered Choose Size Modal (2nd & 4th images) -->
<div class="modal fade" id="chooseSizeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" id="chooseSizeModalDialog" role="document">
        <div class="modal-content border-0 overflow-hidden" id="choose-size-modal-content">
            <div class="text-center p-5">
                <div class="spinner-border text-primary" role="status"></div>
            </div>
        </div>
    </div>
</div>
