<footer class="aura-footer">
    <div class="container">
        <div class="row pb-5 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
            <div class="col-lg-4 mb-4 mb-lg-0 pr-lg-5">
                <a href="<?php echo e(route('home')); ?>" class="d-inline-block mb-3 text-decoration-none">
                    <?php if(get_setting('footer_logo') != null): ?>
                        <img src="<?php echo e(uploaded_asset(get_setting('footer_logo'))); ?>" alt="<?php echo e(env('APP_NAME')); ?>" class="mw-100 h-80px" style="transform: scale(1.3); transform-origin: left center;">
                    <?php else: ?>
                        <span class="aura-brand-wordmark text-white">AURA</span>
                    <?php endif; ?>
                </a>
                <p class="fs-12 mb-3" style="color: #9F9A92; line-height: 1.7;">
                    <?php echo get_setting('about_us_description') ?: 'Architectural silhouettes and enduring wardrobe essentials crafted from traceable natural fibers.'; ?>

                </p>
                <div class="d-flex align-items-center" style="gap: 14px;">
                    <?php if(get_setting('facebook_link')): ?>
                        <a href="<?php echo e(get_setting('facebook_link')); ?>" target="_blank"><i class="lab la-facebook-f fs-16"></i></a>
                    <?php endif; ?>
                    <?php if(get_setting('instagram_link')): ?>
                        <a href="<?php echo e(get_setting('instagram_link')); ?>" target="_blank"><i class="lab la-instagram fs-16"></i></a>
                    <?php endif; ?>
                    <?php if(get_setting('twitter_link')): ?>
                        <a href="<?php echo e(get_setting('twitter_link')); ?>" target="_blank"><i class="lab la-twitter fs-16"></i></a>
                    <?php endif; ?>
                    <?php if(get_setting('youtube_link')): ?>
                        <a href="<?php echo e(get_setting('youtube_link')); ?>" target="_blank"><i class="lab la-youtube fs-16"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-6 col-lg-2 mb-4 mb-lg-0">
                <div class="aura-eyebrow text-white mb-3"><?php echo e(translate('Collections')); ?></div>
                <ul class="list-unstyled fs-12 mb-0" style="line-height: 2.2;">
                    <li><a href="<?php echo e(route('search')); ?>"><?php echo e(translate('All Garments')); ?></a></li>
                    <li><a href="<?php echo e(route('home')); ?>#curated-disciplines"><?php echo e(translate('Curated Disciplines')); ?></a></li>
                    <li><a href="<?php echo e(route('home')); ?>#lookbook"><?php echo e(translate('Lookbook')); ?></a></li>
                    <li><a href="<?php echo e(route('categories.all')); ?>"><?php echo e(translate('All Categories')); ?></a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3 mb-4 mb-lg-0">
                <div class="aura-eyebrow text-white mb-3"><?php echo e(translate('Client Care')); ?></div>
                <ul class="list-unstyled fs-12 mb-0" style="line-height: 2.2;">
                    <li><a href="<?php echo e(route('terms')); ?>"><?php echo e(translate('Terms & Conditions')); ?></a></li>
                    <li><a href="<?php echo e(route('returnpolicy')); ?>"><?php echo e(translate('Return & Exchange Policy')); ?></a></li>
                    <li><a href="<?php echo e(route('supportpolicy')); ?>"><?php echo e(translate('Support Policy')); ?></a></li>
                    <li><a href="<?php echo e(route('privacypolicy')); ?>"><?php echo e(translate('Privacy Policy')); ?></a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <div class="aura-eyebrow text-white mb-3"><?php echo e(translate('Atelier')); ?></div>
                <ul class="list-unstyled fs-12 mb-0" style="line-height: 2; color: #9F9A92;">
                    <?php if(get_setting('contact_address')): ?>
                        <li><?php echo e(get_setting('contact_address')); ?></li>
                    <?php endif; ?>
                    <?php if(get_setting('contact_phone')): ?>
                        <li><?php echo e(get_setting('contact_phone')); ?></li>
                    <?php endif; ?>
                    <?php if(get_setting('contact_email')): ?>
                        <li><?php echo e(get_setting('contact_email')); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="row align-items-center pt-4 fs-12" style="color: #8C8780;">
            <div class="col-md-6 text-center text-md-left mb-2 mb-md-0">
                <?php echo get_setting('frontend_copyright_text') ?: '&copy; ' . date('Y') . ' ' . config('app.name') . '. All rights reserved.'; ?>

            </div>
            <div class="col-md-6 text-center text-md-right">
                <?php if(get_setting('payment_method_images') != null): ?>
                    <?php $__currentLoopData = explode(',', get_setting('payment_method_images')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <img src="<?php echo e(uploaded_asset($value)); ?>" height="24" class="ml-1">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

<div class="aiz-mobile-bottom-nav d-xl-none fixed-bottom bg-white shadow-lg border-top">
    <div class="d-flex justify-content-around align-items-center">
        <a href="<?php echo e(route('home')); ?>" class="text-reset flex-grow-1 text-center py-3 border-right <?php echo e(areActiveRoutes(['home'],'bg-soft-primary')); ?>">
            <i class="las la-home la-2x"></i>
        </a>
        <a href="<?php echo e(route('categories.all')); ?>" class="text-reset flex-grow-1 text-center py-3 border-right <?php echo e(areActiveRoutes(['categories.all'],'bg-soft-primary')); ?>">
            <i class="las la-list-ul la-2x"></i>
        </a>
        <a href="<?php echo e(route('cart')); ?>" class="text-reset flex-grow-1 text-center py-3 border-right <?php echo e(areActiveRoutes(['cart'],'bg-soft-primary')); ?>">
            <span class="d-inline-block position-relative px-2">
                <i class="las la-shopping-cart la-2x"></i>
                <span class="badge badge-circle badge-primary position-absolute absolute-top-right" id="cart_items_sidenav"><?php echo e(Session::has('cart') ? count(Session::get('cart')) : 0); ?></span>
            </span>
        </a>
        <?php if(Auth::check()): ?>
            <a href="<?php echo e(isAdmin() ? route('admin.dashboard') : route('dashboard')); ?>" class="text-reset flex-grow-1 text-center py-2">
                <span class="avatar avatar-sm d-block mx-auto">
                    <img src="<?php echo e(static_asset('assets/img/avatar-place.png')); ?>">
                </span>
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('user.login')); ?>" class="text-reset flex-grow-1 text-center py-2">
                <span class="avatar avatar-sm d-block mx-auto">
                    <img src="<?php echo e(static_asset('assets/img/avatar-place.png')); ?>">
                </span>
            </a>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH D:\laragon\www\disniecom_bd\resources\views/frontend/inc/footer.blade.php ENDPATH**/ ?>