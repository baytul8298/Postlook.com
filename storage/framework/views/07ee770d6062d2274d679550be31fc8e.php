<?php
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
?>
<div class="aura-product-card">
    <div class="aura-card-media">
        <a href="javascript:void(0)" onclick="showAddToCartModal(<?php echo e($product->id); ?>)" class="d-block h-100">
            <img id="aura-card-img-<?php echo e($product->id); ?>"
                 src="<?php echo e($defaultImg); ?>"
                 data-default-src="<?php echo e($defaultImg); ?>"
                 alt="<?php echo e($product->getTranslation('name')); ?>"
                 onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/placeholder.jpg')); ?>';">
        </a>
        <?php if($badge): ?>
            <span class="aura-card-badge <?php echo e($product->is_eco_certified ? 'eco' : ''); ?>"><?php echo e($badge); ?></span>
        <?php endif; ?>
        <a href="javascript:void(0)" onclick="addToWishList(<?php echo e($product->id); ?>)" class="aura-card-wishlist" title="<?php echo e(translate('Add to wishlist')); ?>">
            <i class="la la-heart-o"></i>
        </a>
    </div>

    <div class="aura-card-body">
        <?php if(count($colors) > 0): ?>
            <div class="d-flex align-items-center mb-2" style="gap: 6px;">
                <?php $__currentLoopData = array_slice($colors, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $hex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $cName = optional(\App\Color::where('code', $hex)->first())->name;
                        $cImg = $colorImgMap[$hex] ?? $defaultImg;
                    ?>
                    <button type="button"
                            class="aura-swatch-dot p-0 <?php echo e($idx === 0 ? 'border-dark' : ''); ?>"
                            style="background-color: <?php echo e($hex); ?>; cursor: pointer;"
                            title="<?php echo e($cName); ?>"
                            onclick="var img = document.getElementById('aura-card-img-<?php echo e($product->id); ?>'); if (img) { img.src = '<?php echo e($cImg); ?>'; } $(this).siblings('.aura-swatch-dot').removeClass('border-dark'); $(this).addClass('border-dark');"></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <a href="<?php echo e(route('product', $product->slug)); ?>" class="aura-card-title text-truncate text-decoration-none">
            <?php echo e($product->getTranslation('name')); ?>

        </a>
        <div class="aura-card-subtitle text-truncate">
            <?php echo e($product->getTranslation('subtitle') ?: ($product->fabric_composition ?: translate('Atelier Essential'))); ?>

        </div>

        <div class="mt-auto d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--aura-border) !important;">
            <div>
                <span class="fw-600 fs-14" style="color: var(--aura-text);"><?php echo e(home_discounted_base_price($product->id)); ?></span>
                <?php if(home_base_price($product->id) != home_discounted_base_price($product->id)): ?>
                    <del class="fs-11 ml-1" style="color: var(--aura-muted);"><?php echo e(home_base_price($product->id)); ?></del>
                <?php endif; ?>
            </div>
            <button type="button" onclick="showAddToCartModal(<?php echo e($product->id); ?>)" class="btn btn-link p-0 fs-11 fw-600 text-uppercase text-dark" style="letter-spacing: 0.1em;">
                <?php echo e(translate('View')); ?>

            </button>
        </div>
    </div>
</div>
<?php /**PATH D:\laragon\www\disniecom_bd\resources\views/frontend/partials/aura_product_card.blade.php ENDPATH**/ ?>