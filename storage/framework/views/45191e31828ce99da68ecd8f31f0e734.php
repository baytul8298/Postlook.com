<!-- Top Announcement Bar -->
<div class="aura-announcement">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="text-truncate">
                <?php echo e(get_setting('top_announcement_text') ?: 'Complimentary Express Shipping on Orders Over $200'); ?>

            </div>
            <div class="d-none d-md-flex align-items-center gap-3" style="gap: 18px;">
                <a href="<?php echo e(route('home')); ?>#craft-manifest"><?php echo e(translate('Our Craft')); ?></a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(translate('My Panel')); ?></a>
                    <?php else: ?>
                        <a href="<?php echo e(route('dashboard')); ?>"><?php echo e(translate('My Account')); ?></a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('logout')); ?>"><?php echo e(translate('Logout')); ?></a>
                <?php else: ?>
                    <a href="<?php echo e(route('user.login')); ?>"><?php echo e(translate('Login')); ?></a>
                    <a href="<?php echo e(route('user.registration')); ?>"><?php echo e(translate('Register')); ?></a>
                <?php endif; ?>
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
                <a href="<?php echo e(route('search')); ?>" class="aura-nav-link pl-0"><?php echo e(translate('Clothing')); ?></a>
                <a href="<?php echo e(route('home')); ?>#curated-disciplines" class="aura-nav-link"><?php echo e(translate('Curated')); ?></a>
                <a href="<?php echo e(route('home')); ?>#lookbook" class="aura-nav-link"><?php echo e(translate('Lookbook')); ?></a>
                <a href="<?php echo e(route('home')); ?>#craft-manifest" class="aura-nav-link"><?php echo e(translate('Our Craft')); ?></a>
            </nav>

            <!-- Mobile Menu Toggle -->
            <div class="d-lg-none">
                <a href="javascript:void(0);" class="text-reset p-1" data-toggle="class-toggle" data-target=".aura-mobile-drawer">
                    <i class="las la-bars fs-22"></i>
                </a>
            </div>

            <!-- Center Brand Logo -->
            <a href="<?php echo e(route('home')); ?>" class="text-decoration-none d-inline-flex align-items-center">
                <?php $header_logo = get_setting('header_logo'); ?>
                <?php if($header_logo != null): ?>
                    <img src="<?php echo e(uploaded_asset($header_logo)); ?>" alt="<?php echo e(env('APP_NAME')); ?>" class="mw-100 h-30px h-md-35px">
                <?php else: ?>
                    <span class="aura-brand-wordmark">AURA</span>
                <?php endif; ?>
            </a>

            <!-- Right Actions -->
            <div class="d-flex align-items-center" style="gap: 14px;">
                <a href="javascript:void(0);" class="text-reset" data-toggle="class-toggle" data-target=".aura-search-drawer" title="<?php echo e(translate('Search')); ?>">
                    <i class="las la-search fs-20"></i>
                </a>
                <a href="<?php echo e(route('wishlists.index')); ?>" class="text-reset d-none d-sm-inline-block" title="<?php echo e(translate('Wishlist')); ?>">
                    <i class="la la-heart-o fs-20"></i>
                </a>
                <div class="nav-cart-box dropdown" id="cart_items">
                    <?php echo $__env->make('frontend.partials.cart', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <a href="<?php echo e(route('home')); ?>#selected-garments" class="aura-btn-dark d-none d-md-inline-flex py-2 px-3" style="font-size: 10px;">
                    <?php echo e(translate('Shop Now')); ?>

                </a>
            </div>
        </div>
    </div>

    <!-- Collapsible Search Drawer -->
    <div class="aura-search-drawer d-none border-top bg-white py-3" style="border-color: var(--aura-border) !important;">
        <div class="container">
            <div class="position-relative">
                <form action="<?php echo e(route('search')); ?>" method="GET" class="stop-propagation">
                    <div class="input-group">
                        <input type="text" class="form-control border-0 bg-light" id="search" name="q" placeholder="<?php echo e(translate('Search garments, fabrics, collections...')); ?>" autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn aura-btn-dark" type="submit"><?php echo e(translate('Search')); ?></button>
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
            <a href="<?php echo e(route('search')); ?>" class="aura-nav-link"><?php echo e(translate('Clothing')); ?></a>
            <a href="<?php echo e(route('home')); ?>#curated-disciplines" class="aura-nav-link"><?php echo e(translate('Curated')); ?></a>
            <a href="<?php echo e(route('home')); ?>#lookbook" class="aura-nav-link"><?php echo e(translate('Lookbook')); ?></a>
            <a href="<?php echo e(route('home')); ?>#craft-manifest" class="aura-nav-link"><?php echo e(translate('Our Craft')); ?></a>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(isAdmin() ? route('admin.dashboard') : route('dashboard')); ?>" class="aura-nav-link"><?php echo e(translate('My Account')); ?></a>
                <a href="<?php echo e(route('logout')); ?>" class="aura-nav-link text-danger"><?php echo e(translate('Logout')); ?></a>
            <?php else: ?>
                <a href="<?php echo e(route('user.login')); ?>" class="aura-nav-link"><?php echo e(translate('Login')); ?></a>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php /**PATH D:\laragon\www\disniecom_bd\resources\views/frontend/inc/nav.blade.php ENDPATH**/ ?>