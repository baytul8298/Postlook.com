<?php $__env->startSection('content'); ?>
<?php
    $heroStats = json_decode(get_setting('hero_stats_json') ?? '[]', true);
    if (empty($heroStats)) {
        $heroStats = [
            ['value' => '100%', 'label' => 'Organic Materials'],
            ['value' => '30-Day', 'label' => 'Complimentary Returns'],
            ['value' => '4.9/5', 'label' => 'Client Rating'],
        ];
    }
    $heroImage = $heroSlide
        ? (is_numeric($heroSlide->photo) ? uploaded_asset($heroSlide->photo) : my_asset($heroSlide->photo))
        : static_asset('assets/img/placeholder-rect.jpg');
    $spotlightProduct = optional($heroSlide)->featuredProduct;
?>

<!-- 1. Split Editorial Hero -->
<section class="aura-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 pr-lg-5 mb-5 mb-lg-0">
                <div class="aura-eyebrow">
                    <?php echo e(optional($heroSlide)->eyebrow_text ?: 'AUTUMN / WINTER 2026 COLLECTION'); ?>

                </div>
                <h1 class="aura-hero-title">
                    <?php echo nl2br(e(optional($heroSlide)->title ?: "Sculpted Form,\nTimeless Presence.")); ?>

                </h1>
                <p class="aura-hero-subtitle">
                    <?php echo e(optional($heroSlide)->subtitle ?: 'Architectural silhouettes crafted from traceable organic cottons, extra-fine merino wool, and enduring European linens.'); ?>

                </p>
                <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                    <a href="<?php echo e(optional($heroSlide)->cta_primary_url ?: route('search')); ?>" class="aura-btn-dark">
                        <?php echo e(optional($heroSlide)->cta_primary_text ?: translate('Explore Collection')); ?>

                        <i class="las la-arrow-right"></i>
                    </a>
                    <a href="<?php echo e(optional($heroSlide)->cta_secondary_url ?: '#lookbook'); ?>" class="aura-btn-outline">
                        <?php echo e(optional($heroSlide)->cta_secondary_text ?: translate('View Lookbook')); ?>

                    </a>
                </div>

                <div class="aura-hero-stats">
                    <div class="row">
                        <?php $__currentLoopData = $heroStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-4">
                                <div class="aura-hero-stat-val"><?php echo e($stat['value'] ?? ''); ?></div>
                                <div class="aura-hero-stat-lbl"><?php echo e($stat['label'] ?? ''); ?></div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="aura-hero-media">
                    <div class="aura-hero-img-wrap">
                        <img src="<?php echo e($heroImage); ?>" alt="<?php echo e(optional($heroSlide)->title ?: 'Editorial Hero'); ?>"
                             onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/placeholder-rect.jpg')); ?>';">
                    </div>

                    <?php if(optional($heroSlide)->badge_text): ?>
                        <span class="aura-hero-pill"><?php echo e($heroSlide->badge_text); ?></span>
                    <?php else: ?>
                        <span class="aura-hero-pill"><?php echo e(translate('Limited Edition Drop')); ?></span>
                    <?php endif; ?>

                    <?php if($spotlightProduct): ?>
                        <div class="aura-hero-spotlight">
                            <img src="<?php echo e(uploaded_asset($spotlightProduct->thumbnail_img)); ?>"
                                 alt="<?php echo e($spotlightProduct->getTranslation('name')); ?>"
                                 class="rounded" style="width: 52px; height: 64px; object-fit: cover;">
                            <div class="flex-grow-1 min-w-0">
                                <div class="aura-eyebrow" style="font-size: 9px;"><?php echo e(translate('Featured Piece')); ?></div>
                                <div class="fw-600 fs-13 text-truncate"><?php echo e($spotlightProduct->getTranslation('name')); ?></div>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <span class="fs-12 fw-600"><?php echo e(home_discounted_base_price($spotlightProduct->id)); ?></span>
                                    <a href="javascript:void(0)" onclick="showAddToCartModal(<?php echo e($spotlightProduct->id); ?>)" class="fs-11 text-dark fw-600 text-underline">
                                        <?php echo e(translate('Inspect')); ?>

                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Curated Disciplines (4-Column Category Showcase) -->
<section id="curated-disciplines" class="aura-section">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-6">
                <div class="aura-eyebrow mb-2"><?php echo e(translate('Explore By Category')); ?></div>
                <h2 class="aura-section-title mb-0"><?php echo e(translate('Curated Disciplines')); ?></h2>
            </div>
            <div class="col-lg-6 text-lg-right mt-2 mt-lg-0">
                <p class="mb-0 fs-13" style="color: var(--aura-muted); max-width: 380px; margin-left: auto;">
                    <?php echo e(translate('Thoughtfully organized wardrobe essentials designed to pair effortlessly across seasons.')); ?>

                </p>
            </div>
        </div>

        <div class="row gutters-10">
            <?php $__currentLoopData = $curatedCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-lg-3 mb-3">
                    <a href="<?php echo e(route('products.category', $category->slug)); ?>" class="aura-discipline-card text-decoration-none">
                        <img src="<?php echo e(uploaded_asset($category->banner)); ?>"
                             alt="<?php echo e($category->getTranslation('name')); ?>"
                             onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/placeholder.jpg')); ?>';">
                        <div class="aura-discipline-overlay">
                            <div class="aura-discipline-title"><?php echo e($category->getTranslation('name')); ?></div>
                            <?php if($category->getTranslation('tagline')): ?>
                                <div class="aura-discipline-tagline"><?php echo e($category->getTranslation('tagline')); ?></div>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- 3. Selected Garments (Filterable Product Grid) -->
<section id="selected-garments" class="aura-section pt-0">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-5 mb-3 mb-lg-0">
                <div class="aura-eyebrow mb-2"><?php echo e(translate('Curated Selection')); ?></div>
                <h2 class="aura-section-title mb-0"><?php echo e(translate('Selected Garments')); ?></h2>
            </div>
            <div class="col-lg-7">
                <div class="aura-filter-tabs justify-content-lg-end">
                    <button type="button" class="aura-filter-tab active" data-category="all"><?php echo e(translate('All Pieces')); ?></button>
                    <?php $__currentLoopData = $filterCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="aura-filter-tab" data-category="<?php echo e($fCat->id); ?>"><?php echo e($fCat->getTranslation('name')); ?></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div class="row gutters-10" id="selected-garments-grid">
            <?php $__currentLoopData = $selectedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <?php echo $__env->make('frontend.partials.aura_product_card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="aura-archive-banner d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <div class="mb-3 mb-md-0">
                <div class="aura-eyebrow mb-1" style="color: var(--aura-text);"><?php echo e(get_setting('archive_cta_title') ?: 'LOOKING FOR SOMETHING SPECIFIC?'); ?></div>
                <div class="fs-13" style="color: var(--aura-muted);"><?php echo e(get_setting('archive_cta_subtitle') ?: 'Explore our complete seasonal archive and atelier essentials.'); ?></div>
            </div>
            <a href="<?php echo e(get_setting('archive_cta_url') ?: route('search')); ?>" class="aura-btn-dark">
                <?php echo e(translate('Explore Full Archive')); ?>

            </a>
        </div>
    </div>
</section>

<!-- 4. The Modern Uniform (Interactive Lookbook Hotspots) -->
<?php if($lookbook): ?>
<section id="lookbook" class="aura-lookbook-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="aura-eyebrow mb-2" style="color: #A9A49C;">
                <?php echo e($lookbook->eyebrow_text ?: translate('The Seasonal Edit')); ?>

            </div>
            <h2 class="aura-section-title text-white mb-2"><?php echo e($lookbook->title); ?></h2>
            <?php if($lookbook->subtitle): ?>
                <p class="fs-13 mx-auto mb-0" style="color: #B6B1A9; max-width: 520px;"><?php echo e($lookbook->subtitle); ?></p>
            <?php endif; ?>
        </div>

        <div class="aura-lookbook-canvas">
            <img src="<?php echo e(uploaded_asset($lookbook->image)); ?>"
                 alt="<?php echo e($lookbook->title); ?>"
                 onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/placeholder-rect.jpg')); ?>';">

            <?php $__currentLoopData = $lookbook->hotspots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($spot->product): ?>
                    <button type="button"
                            class="aura-hotspot-pin"
                            style="left: <?php echo e($spot->x_percent); ?>%; top: <?php echo e($spot->y_percent); ?>%;"
                            title="<?php echo e($spot->custom_label ?: $spot->product->getTranslation('name')); ?>"
                            onclick="showAddToCartModal(<?php echo e($spot->product->id); ?>)">
                        <?php echo e($spot->hotspot_number); ?>

                    </button>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="aura-lookbook-hint">
                <span><?php echo e($lookbook->hint_text ?: translate('Click any numbered pin to inspect & shop individual garments')); ?></span>
                <span class="aura-eyebrow" style="color: #D8D3CA;"><?php echo e($lookbook->hotspots->count()); ?> <?php echo e(translate('Pieces')); ?></span>
            </div>
        </div>

        <?php if($lookbook->quote_text): ?>
            <div class="text-center mt-4 pt-2">
                <p class="aura-serif fs-20 mb-1" style="color: #EAE6DF;">"<?php echo e($lookbook->quote_text); ?>"</p>
                <?php if($lookbook->quote_author): ?>
                    <div class="aura-eyebrow" style="color: #9C978E;">— <?php echo e($lookbook->quote_author); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php else: ?>
<section id="lookbook" class="aura-lookbook-section">
    <div class="container text-center">
        <div class="aura-eyebrow mb-2" style="color: #A9A49C;"><?php echo e(translate('The Seasonal Edit')); ?></div>
        <h2 class="aura-section-title text-white mb-2"><?php echo e(translate('The Modern Uniform')); ?></h2>
        <p class="fs-13 mx-auto mb-0" style="color: #B6B1A9; max-width: 500px;">
            <?php echo e(translate('Add an active Lookbook from Admin → Content → Lookbooks to display interactive shop-the-look hotspots here.')); ?>

        </p>
    </div>
</section>
<?php endif; ?>

<!-- 5. The Craft Manifest -->
<section id="craft-manifest" class="aura-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="aura-eyebrow mb-2"><?php echo e(translate('Our Philosophy')); ?></div>
            <h2 class="aura-section-title mb-2"><?php echo e(get_setting('craft_section_title') ?: translate('The Craft Manifest')); ?></h2>
            <p class="fs-13 mx-auto mb-0" style="color: var(--aura-muted); max-width: 520px;">
                <?php echo e(get_setting('craft_section_subtitle') ?: translate('Every garment is built with intention, precision, and enduring materials.')); ?>

            </p>
        </div>

        <div class="row gutters-10">
            <?php $__currentLoopData = $craftPillars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pillar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="aura-craft-card">
                        <div class="aura-craft-icon">
                            <i class="<?php echo e($pillar->icon ?: 'las la-leaf'); ?>"></i>
                        </div>
                        <h5 class="aura-serif fs-20 fw-600 mb-2"><?php echo e($pillar->title); ?></h5>
                        <p class="fs-12 mb-0" style="color: var(--aura-muted); line-height: 1.65;">
                            <?php echo e($pillar->description); ?>

                        </p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- 6. Press Mentions & Verified Testimonials -->
<section id="press-testimonials" class="aura-section pt-0">
    <div class="container">
        <?php if($pressMentions->count() > 0): ?>
            <div class="aura-press-strip">
                <div class="row align-items-center text-center">
                    <?php $__currentLoopData = $pressMentions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $press): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <span class="aura-press-name"><?php echo e($press->publication_name); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if($featuredReviews->count() > 0): ?>
            <div class="row gutters-10">
                <?php $__currentLoopData = $featuredReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-4 mb-3">
                        <div class="aura-review-card d-flex flex-column">
                            <div class="mb-3 text-warning fs-14">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="las la-star <?php echo e($i <= $review->rating ? '' : 'opacity-40'); ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="fs-13 mb-4 flex-grow-1" style="line-height: 1.65; color: var(--aura-text);">
                                "<?php echo e(Str::limit($review->comment, 160)); ?>"
                            </p>
                            <div class="d-flex align-items-center pt-2 border-top" style="border-color: var(--aura-border) !important; gap: 10px;">
                                <div class="rounded-circle bg-dark text-white d-inline-flex align-items-center justify-content-center fs-12 fw-600" style="width: 34px; height: 34px;">
                                    <?php echo e(strtoupper(substr(optional($review->user)->name ?? 'C', 0, 1))); ?>

                                </div>
                                <div>
                                    <div class="fw-600 fs-12"><?php echo e(optional($review->user)->name ?? translate('Verified Client')); ?></div>
                                    <div class="fs-11" style="color: var(--aura-muted);">
                                        <?php echo e($review->reviewer_title ?: translate('Verified Buyer')); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 7. Join The Atelier Circle (Newsletter) -->
<section id="atelier-newsletter" class="aura-newsletter">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 520px;">
            <div class="aura-eyebrow mb-2"><?php echo e(translate('Private Access')); ?></div>
            <h2 class="aura-section-title mb-2"><?php echo e(get_setting('newsletter_title') ?: translate('Join The Atelier Circle')); ?></h2>
            <p class="fs-13 mb-4" style="color: var(--aura-muted);">
                <?php echo e(get_setting('newsletter_subtitle') ?: translate('Receive private access to seasonal drops, archival releases, and atelier notes.')); ?>

            </p>
            <form action="<?php echo e(route('subscribers.store')); ?>" method="POST" class="d-flex flex-column flex-sm-row" style="gap: 8px;">
                <?php echo csrf_field(); ?>
                <input type="email" name="email" class="form-control bg-white" placeholder="<?php echo e(translate('Enter your email address')); ?>" required style="height: 44px; border-color: var(--aura-border);">
                <button type="submit" class="aura-btn-dark" style="height: 44px; white-space: nowrap;">
                    <?php echo e(translate('Subscribe')); ?>

                </button>
            </form>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    $(document).on('click', '.aura-filter-tab', function () {
        var $btn = $(this);
        var categoryId = $btn.data('category');
        $('.aura-filter-tab').removeClass('active');
        $btn.addClass('active');

        $('#selected-garments-grid').css('opacity', 0.5);
        $.post('<?php echo e(route('home.garments.filter')); ?>', {
            _token: '<?php echo e(csrf_token()); ?>',
            category_id: categoryId
        }, function (res) {
            $('#selected-garments-grid').html(res.html).css('opacity', 1);
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\disniecom_bd\resources\views/frontend/index.blade.php ENDPATH**/ ?>