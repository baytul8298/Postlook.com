# Clothing E-Commerce Database Schema Extension Plan

**Reference DB:** `disniecom_bd (2).sql`  
**Goal:** Keep all existing tables and columns 100% intact (backward-compatible) while adding the missing columns and new tables required to power the **Aura-style Luxury Clothing E-Commerce** homepage and product quick-view/detail layout dynamically from the backend.

---

## 1. Layout-to-Database Mapping Overview

| Layout Section | Existing Support in DB | Missing / Needs Extension |
|---|---|---|
| **Top Bar & Header Nav** | `business_settings`, `links`, `categories` | Header nav links & announcement bar keys in `business_settings` |
| **Hero Split Section + Floating Product Card** | `sliders` (`photo`, `link`, `published`) | Eyebrow, headline, subtitle, badge, dual CTAs, hero stats, `featured_product_id` |
| **Curated Disciplines (4 Category Cards)** | `categories` (`name`, `banner`, `featured`, `category_sl`) | `tagline` (short subtitle), `is_curated` flag |
| **Selected Garments (Filterable Grid)** | `products`, `colors`, `wishlists` | `subtitle` (fabric/material line), `badge_text`, `is_new_arrival`, `is_eco_certified` |
| **Product Quick-View / Detail Modal** | `products`, `product_stocks`, `colors`, `attributes`, `reviews` | `short_description`, `fit_type`, `model_info`, `fabric_composition`, `care_instructions`, `size_guide_id`, `product_stocks.image` (color-wise image) |
| **The Modern Uniform (Shop-the-Look Hotspots)** | *(None)* | New `lookbooks` + `lookbook_hotspots` tables |
| **The Craft Manifest (4 Brand Pillars)** | *(None)* | New `craft_pillars` table (or `site_features`) |
| **Press Logos & Client Testimonials** | `reviews` (product reviews only) | `reviews.is_featured`, `reviews.reviewer_location`; new `press_mentions` table |
| **Newsletter ("Join The Atelier Circle") & Footer** | `subscribers`, `business_settings`, `links` | Newsletter heading/subtitle keys in `business_settings` |

---

## 2. Existing Tables: Columns to Add (`ALTER TABLE`)

All new columns are `NULL`-able or have safe defaults so existing data and queries continue working without breaking.

### A. `products` Table
Needed for clothing-specific metadata, card badges, fabric/material subtitles, and quick-view modal details.

```sql
ALTER TABLE `products`
  ADD COLUMN `subtitle` VARCHAR(255) NULL AFTER `name` COMMENT 'e.g. Extra-Fine 19.5 Micron Australian Wool',
  ADD COLUMN `short_description` TEXT NULL AFTER `subtitle` COMMENT 'Concise editorial summary for Quick View modal',
  ADD COLUMN `badge_text` VARCHAR(50) NULL AFTER `featured` COMMENT 'e.g. BEST SELLER, ECO CERTIFIED, NEW ARRIVAL, LIMITED',
  ADD COLUMN `is_eco_certified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `badge_text`,
  ADD COLUMN `is_new_arrival` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_eco_certified`,
  ADD COLUMN `fabric_composition` VARCHAR(255) NULL AFTER `unit` COMMENT 'e.g. 100% Organic Cotton / 100% Merino Wool',
  ADD COLUMN `fit_type` VARCHAR(100) NULL AFTER `fabric_composition` COMMENT 'e.g. Boxy Fit, Tailored Fit, Relaxed Fit',
  ADD COLUMN `model_info` VARCHAR(255) NULL AFTER `fit_type` COMMENT 'e.g. Model is 6ft 1in and wears size M',
  ADD COLUMN `care_instructions` TEXT NULL AFTER `model_info` COMMENT 'Washing / dry clean instructions',
  ADD COLUMN `size_guide_id` INT(11) NULL AFTER `care_instructions` COMMENT 'FK to size_guides.id',
  ADD COLUMN `trust_badges` JSON NULL AFTER `size_guide_id` COMMENT 'Optional per-product trust highlights';
```

> **Note for `product_translations`:** If multi-language support is needed for `subtitle` and `short_description`, also add them to `product_translations`:
> ```sql
> ALTER TABLE `product_translations`
>   ADD COLUMN `subtitle` VARCHAR(255) NULL AFTER `name`,
>   ADD COLUMN `short_description` TEXT NULL AFTER `subtitle`;
> ```

---

### B. `product_stocks` Table
Needed so selecting a color swatch in the Quick-View modal or Product Card can switch to that color's image, and to support explicit size/color filtering.

```sql
ALTER TABLE `product_stocks`
  ADD COLUMN `image` VARCHAR(255) NULL AFTER `qty` COMMENT 'Upload ID or path for variant/color-specific photo';
```

---

### C. `categories` Table
Needed for the **"Curated Disciplines"** 4-card showcase (short tagline below category title + explicit curated flag/order).

```sql
ALTER TABLE `categories`
  ADD COLUMN `tagline` VARCHAR(150) NULL AFTER `name` COMMENT 'e.g. Architectural silhouettes, Grade-A Mongolian fibers',
  ADD COLUMN `is_curated` TINYINT(1) NOT NULL DEFAULT 0 AFTER `featured` COMMENT '1 = Show in Curated Disciplines homepage section';
```

> Optional multi-language support:
> ```sql
> ALTER TABLE `category_translations`
>   ADD COLUMN `tagline` VARCHAR(150) NULL AFTER `name`;
> ```

---

### D. `sliders` Table
Needed for the **Split Editorial Hero** (eyebrow, serif headline, description, "LIMITED EDITION DROP" badge, 2 CTA buttons, and floating spotlight product card).

```sql
ALTER TABLE `sliders`
  ADD COLUMN `eyebrow_text` VARCHAR(120) NULL AFTER `id` COMMENT 'e.g. AUTUMN / WINTER 2026 COLLECTION',
  ADD COLUMN `title` VARCHAR(255) NULL AFTER `eyebrow_text` COMMENT 'e.g. Sculpted Form, Timeless Presence.',
  ADD COLUMN `subtitle` TEXT NULL AFTER `title`,
  ADD COLUMN `badge_text` VARCHAR(60) NULL AFTER `subtitle` COMMENT 'e.g. LIMITED EDITION DROP',
  ADD COLUMN `cta_primary_text` VARCHAR(80) NULL AFTER `link`,
  ADD COLUMN `cta_primary_url` VARCHAR(500) NULL AFTER `cta_primary_text`,
  ADD COLUMN `cta_secondary_text` VARCHAR(80) NULL AFTER `cta_primary_url`,
  ADD COLUMN `cta_secondary_url` VARCHAR(500) NULL AFTER `cta_secondary_text`,
  ADD COLUMN `featured_product_id` INT(11) NULL AFTER `cta_secondary_url` COMMENT 'Product shown in floating hero card',
  ADD COLUMN `sort_order` INT(11) NOT NULL DEFAULT 0 AFTER `published`;
```

---

### E. `reviews` Table
Needed so verified customer reviews can be curated on the homepage testimonials grid with reviewer location/role.

```sql
ALTER TABLE `reviews`
  ADD COLUMN `is_featured` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status` COMMENT '1 = Show in homepage testimonials',
  ADD COLUMN `reviewer_title` VARCHAR(120) NULL AFTER `comment` COMMENT 'e.g. Verified Buyer • New York';
```

---

## 3. New Tables to Create (`CREATE TABLE`)

### A. `size_guides` (Powers "Size & Fit Guide" in Quick-View Modal)
Clothing products need reusable size charts (e.g., *Tops & Knitwear*, *Trousers*, *Outerwear*) with measurement matrices.

```sql
CREATE TABLE `size_guides` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL COMMENT 'e.g. Men/Unisex Tops & Knitwear',
  `unit` VARCHAR(10) NOT NULL DEFAULT 'in' COMMENT 'in or cm',
  `columns_json` JSON NOT NULL COMMENT 'e.g. ["Size","Chest","Shoulder","Length"]',
  `rows_json` JSON NOT NULL COMMENT 'e.g. [["S","38","17","26.5"],["M","40","18","27.5"]]',
  `fit_note` TEXT NULL COMMENT 'e.g. Fits true to size. Take your normal size.',
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### B. `lookbooks` & `lookbook_hotspots` (Powers "The Modern Uniform" Interactive Hotspot Section)
Supports the dark editorial section with clickable/hoverable numbered hotspots (`1`, `2`, `3`, `4`) mapped to real products.

```sql
CREATE TABLE `lookbooks` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `eyebrow_text` VARCHAR(120) NULL COMMENT 'e.g. THE SEASONAL EDIT',
  `title` VARCHAR(200) NOT NULL COMMENT 'e.g. The Modern Uniform',
  `subtitle` TEXT NULL,
  `image` VARCHAR(255) NOT NULL COMMENT 'Upload ID or path for editorial lookbook image',
  `quote_text` TEXT NULL COMMENT 'Editorial quote shown below the image',
  `quote_author` VARCHAR(120) NULL,
  `hint_text` VARCHAR(255) NULL DEFAULT 'Hover or click hotspots to inspect individual garments',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `lookbook_hotspots` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `lookbook_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `hotspot_number` INT(11) NOT NULL DEFAULT 1,
  `x_percent` DECIMAL(5,2) NOT NULL COMMENT 'Horizontal position 0.00 - 100.00',
  `y_percent` DECIMAL(5,2) NOT NULL COMMENT 'Vertical position 0.00 - 100.00',
  `custom_label` VARCHAR(120) NULL COMMENT 'Optional override label',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lookbook_id` (`lookbook_id`),
  KEY `idx_product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### C. `craft_pillars` (Powers "The Craft Manifest" 4-Card Section)
Manages the 4 brand pillar cards (icon, title, description) cleanly from Admin.

```sql
CREATE TABLE `craft_pillars` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(120) NOT NULL COMMENT 'e.g. Traceable Materials',
  `description` TEXT NOT NULL,
  `icon` VARCHAR(100) NULL COMMENT 'Icon class (e.g. las la-leaf) or upload ID',
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### D. `press_mentions` (Powers Press Logos Strip: VOGUE, GQ, HARPER'S BAZAAR, MONOCLE)
Stores publication logos and optional press quotes shown above the testimonials.

```sql
CREATE TABLE `press_mentions` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `publication_name` VARCHAR(100) NOT NULL COMMENT 'e.g. VOGUE, GQ, MONOCLE',
  `logo` VARCHAR(255) NULL COMMENT 'Optional SVG/PNG upload ID',
  `quote` TEXT NULL,
  `article_url` VARCHAR(500) NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 4. `business_settings` Keys (No Schema Change Needed)

The existing `business_settings` (`type`, `value`) table can store all global/section-level editorial copy and stats without adding extra tables:

| `type` Key | Example `value` | Used In |
|---|---|---|
| `top_announcement_text` | `Complimentary Express Shipping on Orders Over $200` | Top black announcement bar |
| `hero_stats_json` | `[{"value":"100%","label":"Organic Materials"},{"value":"30-Day","label":"Complimentary Returns"},{"value":"4.9/5","label":"Client Rating"}]` | Hero bottom metrics |
| `selected_garments_tabs` | `[1, 2, 3, 4, 5]` (Category IDs for filter tabs) | Selected Garments section |
| `archive_cta_title` | `LOOKING FOR SOMETHING SPECIFIC?` | Banner below Selected Garments |
| `archive_cta_subtitle` | `Explore our complete seasonal archive and atelier essentials.` | Banner below Selected Garments |
| `archive_cta_url` | `/search` | "EXPLORE FULL ARCHIVE" button |
| `craft_section_title` | `The Craft Manifest` | Craft Manifest heading |
| `craft_section_subtitle` | `Every garment is built with intention, precision, and enduring materials.` | Craft Manifest subtitle |
| `newsletter_title` | `Join The Atelier Circle` | Newsletter section |
| `newsletter_subtitle` | `Receive private access to seasonal drops, archival releases, and atelier notes.` | Newsletter section |
| `product_trust_badges` | `[{"icon":"leaf","text":"Sustainably milled & traceable"},{"icon":"refresh","text":"30-Day complimentary exchanges"}]` | Default Quick-View modal footer |

---

## 5. Seed / Attribute Setup for Clothing (Existing Tables)

No schema change is needed for **Sizes (`S`, `M`, `L`, `XL`)** and **Colors**, because the existing schema already supports them:
1. **`attributes` table:** Ensure a `Size` attribute exists (e.g. `id = 1`, `name = 'Size'`), and use `products.attributes` + `products.choice_options` to store `["S", "M", "L", "XL"]`.
2. **`colors` table:** Seed fashion-specific color names & hex codes (e.g., `Warm Taupe` `#8B7E74`, `Sage Olive` `#5E6B5A`, `Espresso` `#3B2F2F`, `Ivory` `#F5F2EB`).
3. **`product_stocks` table:** Each `(Color + Size)` combination (e.g., `WarmTaupe-S`, `WarmTaupe-M`) stores its own `sku`, `price`, `qty`, and the newly added `image` column.

---

## 6. Recommended Implementation Order

1. **Run SQL / Create Laravel Migrations** for the `ALTER TABLE` and `CREATE TABLE` statements above.
2. **Update Models** (`Product`, `ProductStock`, `Category`, `Slider`, `Review`) with `$fillable` / `$casts` (`json`), and create new models (`SizeGuide`, `Lookbook`, `LookbookHotspot`, `CraftPillar`, `PressMention`).
3. **Update Admin Forms & Controllers** (Product Create/Edit, Category Create/Edit, Slider/Hero, Lookbook, Craft Pillars, Size Guides) so all new fields can be managed from `/admin`.
4. **Build Frontend Blade / Quick-View Modal** matching the Aura layout, pulling data dynamically from these tables.
