# Clothing E-Commerce Implementation Roadmap (Priority & Token-Budgeted)

**Project:** `disniecom_bd` (Laravel 12)  
**Database Status:** Schema migrations (`2026_11_23_000001` & `2026_11_23_000002`) **already applied**.  
**Execution Strategy:** Each **Phase** below is sized to fit comfortably inside **1 AI work session/turn** (4–8 files, focused scope, verifiable before moving to the next Phase).

---

## Phase 0: Route Stability & Clothing Seed Data *(Priority: P0 — Critical Foundation)*
**Goal:** Prevent remaining `.legacy.1` route crashes in Admin CRUD and seed initial clothing data so UI & Admin forms have real records to work with.

- **Tasks:**
  1. Fix remaining `.legacy.1` resource route conflicts in `routes/admin.php` (`subcategories`, `subsubcategories`, `attributes`, `roles`, `flash_deals`, `pick_up_points`, `customer_packages`, `sellers`, `customers`, `languages`, `orders`) using `->except(['edit', 'destroy'])` pattern.
  2. Create `database/seeders/ClothingSetupSeeder.php` to seed:
     - `attributes`: `Size` (`S`, `M`, `L`, `XL`)
     - `colors`: Fashion palette (`Warm Taupe`, `Sage Olive`, `Espresso`, `Ivory`, `Charcoal`, `Midnight Navy`)
     - Sample `size_guides` (Tops & Knitwear, Trousers)
     - 4 `craft_pillars` + 4 `press_mentions`
     - Default `business_settings` keys (top announcement bar, hero stats, archive CTA, newsletter text, default trust badges)
  3. Run `php artisan db:seed --class=ClothingSetupSeeder` & `php artisan route:clear`.
- **Verification:** `php artisan route:list` clean; seeded rows exist in DB.

---

## Phase 1: Eloquent Models & Relationships *(Priority: P1 — Backend Core)*
**Goal:** Wire up all new columns and new tables in Laravel Models.

- **Tasks:**
  1. Update existing models in `app/`:
     - `app/Product.php`: `$fillable`, `$casts` (`trust_badges => array`, `is_eco_certified => boolean`, `is_new_arrival => boolean`), `sizeGuide()` (`belongsTo`), `stocks()` (`hasMany`).
     - `app/ProductTranslation.php`: `$fillable` (`subtitle`, `short_description`).
     - `app/ProductStock.php`: `$fillable` (`image`).
     - `app/Category.php` & `app/CategoryTranslation.php`: `$fillable` (`tagline`, `is_curated`).
     - `app/Slider.php`: `$fillable` (hero fields) + `featuredProduct()` (`belongsTo`).
     - `app/Review.php`: `$fillable` (`is_featured`, `reviewer_title`).
  2. Create 5 new models in `app/`:
     - `app/SizeGuide.php`
     - `app/Lookbook.php`
     - `app/LookbookHotspot.php`
     - `app/CraftPillar.php`
     - `app/PressMention.php`
- **Verification:** `php -l` on all modified/created models + quick `php artisan tinker` model load check.

---

## Phase 2: Admin — Category & Product Clothing Fields *(Priority: P1 — Catalog Management)*
**Goal:** Allow Admin to enter all clothing-specific fields when creating/editing Categories and Products.

- **Tasks (Split into 2A & 2B if needed):**
  - **2A (Categories):**
    - `app/Http/Controllers/CategoryController.php` (`store`, `update`)
    - `resources/views/backend/product/categories/create.blade.php` & `edit.blade.php` (`tagline`, `is_curated` toggle)
  - **2B (Products):**
    - `app/Http/Controllers/ProductController.php` (`store`, `update`, `sku_combination`, `sku_combination_edit`)
    - `resources/views/backend/product/products/create.blade.php` & `edit.blade.php` (`subtitle`, `short_description`, `badge_text`, `is_eco_certified`, `is_new_arrival`, `fabric_composition`, `fit_type`, `model_info`, `care_instructions`, `size_guide_id` dropdown)
    - `resources/views/backend/product/products/sku_combinations.blade.php` & `sku_combinations_edit.blade.php` (`image` upload input per variant)
- **Verification:** Create/edit a Category and a clothing Product from `/admin` and verify all fields save to DB.

---

## Phase 3: Admin — Size Guides & Featured Reviews *(Priority: P2)*
**Goal:** Manage reusable Size & Fit Guides and curate homepage customer testimonials.

- **Tasks:**
  1. Create `app/Http/Controllers/SizeGuideController.php` + resource routes in `routes/admin.php`.
  2. Create views in `resources/views/backend/product/size_guides/` (`index.blade.php`, `create.blade.php`, `edit.blade.php`).
  3. Update `app/Http/Controllers/ReviewController.php` + `resources/views/backend/product/reviews/index.blade.php` (toggle `is_featured`, edit `reviewer_title`).
  4. Add sidebar link for **Size Guides** in `resources/views/backend/inc/admin_sidenav.blade.php`.
- **Verification:** Create/edit a Size Guide and mark a Review as featured from `/admin`.

---

## Phase 4: Admin — Homepage Editorial CMS (Hero, Lookbook, Craft, Press) *(Priority: P2)*
**Goal:** Make all homepage editorial sections dynamically manageable from `/admin`.

- **Sub-batch 4A (Hero Sliders & Global Copy):**
  - Update `app/Http/Controllers/SliderController.php` + `resources/views/backend/website_settings/sliders/` (`eyebrow_text`, `title`, `subtitle`, `badge_text`, `cta_primary_*`, `cta_secondary_*`, `featured_product_id`).
  - Add homepage editorial settings fields (Announcement bar, Hero stats, Newsletter, Archive CTA) to `resources/views/backend/website_settings/pages/home_page_edit.blade.php` (or dedicated settings tab).
- **Sub-batch 4B (Lookbook Hotspots, Craft Pillars, Press Mentions):**
  - Create `LookbookController`, `CraftPillarController`, `PressMentionController` + routes in `routes/admin.php`.
  - Create Admin CRUD views under `resources/views/backend/website_settings/` (including interactive click-to-place X/Y% hotspot picker for Lookbooks).
  - Add menu items to `resources/views/backend/inc/admin_sidenav.blade.php`.
- **Verification:** Save a Hero slide, a Lookbook with hotspots, Craft Pillars, and Press Mentions from `/admin`.

---

## Phase 5: Frontend — Theme Foundation, Header, Hero & Curated Disciplines *(Priority: P1 — Public UI Top Half)*
**Goal:** Establish the **Aura** luxury clothing visual system (typography, colors, spacing) and top half of the homepage.

- **Tasks:**
  1. Create `public/assets/css/aura-theme.css` (Serif display font + clean sans-serif body, `#F8F6F2` warm stone background, `#141414` charcoal dark sections) and include it in `resources/views/frontend/layouts/app.blade.php`.
  2. Redesign `resources/views/frontend/inc/nav.blade.php` (Top black announcement bar + centered logo header with left nav links & right search/account/cart/CTA).
  3. Update `app/Http/Controllers/HomeController.php@index` to pass hero slider + featured product, curated categories, craft pillars, lookbook + hotspots, press mentions, and featured reviews.
  4. Build Top Half of `resources/views/frontend/index.blade.php`:
     - **Split Editorial Hero** (headline, dual CTAs, 3 trust metrics, right image with badge + floating spotlight product card).
     - **Curated Disciplines** (4-column portrait category cards with tagline).
- **Verification:** Load `http://disniecom_bd.test/` and verify Header, Hero, and Curated Disciplines render dynamically from DB.

---

## Phase 6: Frontend — Selected Garments Grid & Product Quick-View Modal *(Priority: P1 — Core Shopping UI)*
**Goal:** Build the filterable clothing product grid and the exact Quick-View / Detail Modal (Image 2).

- **Tasks:**
  1. Build **Selected Garments** section in `resources/views/frontend/index.blade.php` (Category filter tabs `ALL PIECES`, `OUTERWEAR`, etc. + 4-column product cards with badge, wishlist heart, clickable color swatches, fabric subtitle, price/discount, Quick View button + "Explore Full Archive" banner).
  2. Add AJAX filter endpoint in `HomeController` + route in `routes/web.php` for smooth category tab switching.
  3. Redesign `resources/views/frontend/partials/addToCart.blade.php` (Quick-View Modal matching Image 2):
     - Left gallery + thumbnail switcher (auto-switches on color swatch click using `product_stocks.image`).
     - Right column: `ECO CERTIFIED` badge, `★ rating (count reviews)`, title, uppercase `subtitle`, price + strike-through, `short_description`, `COLOR: NAME` swatches, `SELECT SIZE` (`S/M/L/XL`) + **Size & Fit Guide** modal trigger, `ADD TO SHOPPING BAG`, wishlist button, bottom trust badges.
- **Verification:** Filter tabs work, Quick-View modal opens on product click, color/size selection updates price/image, and Add to Cart works.

---

## Phase 7: Frontend — Lookbook Hotspots, Craft Manifest, Press/Reviews & Footer *(Priority: P2 — Public UI Bottom Half)*
**Goal:** Complete the lower half of the homepage and footer.

- **Tasks:**
  1. **The Modern Uniform** dark section in `index.blade.php` (image with numbered hotspot pins `1, 2, 3, 4` + interactive product preview popover/card + editorial quote).
  2. **The Craft Manifest** 4-card grid.
  3. **Press Mentions** logo strip + **Verified Buyer Testimonials** 3-card grid.
  4. **Join The Atelier Circle** newsletter section (wired to existing `subscribers.store` route) + Dark Footer in `resources/views/frontend/inc/footer.blade.php`.
- **Verification:** Full homepage scroll matches reference layout; hotspot pins, newsletter submit, and footer links all work.

---

## Phase 8: End-to-End QA & Polish *(Priority: P3 — Final Check)*
**Goal:** Final verification across desktop/mobile and core e-commerce flows.

- **Checklist:**
  - Guest & logged-in user flows (`/`, `/login`, `/product/{slug}`, Quick-View modal, Cart, Wishlist, Checkout).
  - Admin CRUD for Products, Categories, Size Guides, Sliders, Lookbooks, Craft Pillars, Press Mentions, Reviews.
  - Responsive layout check (mobile/tablet/desktop) and `storage/logs/laravel.log` clean (no 500/404 errors).
