<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClothingSetupSeeder extends Seeder
{
    /**
     * Seed initial clothing attributes, colors, size guides, craft pillars,
     * press mentions, and default business_settings keys (idempotent).
     */
    public function run(): void
    {
        $now = now();

        // 1. Clothing Size Attribute
        if (!DB::table('attributes')->where('name', 'Size')->exists()) {
            DB::table('attributes')->insert([
                'name' => 'Size',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 2. Fashion Color Palette
        $colors = [
            ['name' => 'Warm Taupe', 'code' => '#8B7E74'],
            ['name' => 'Sage Olive', 'code' => '#5E6B5A'],
            ['name' => 'Espresso', 'code' => '#3B2F2F'],
            ['name' => 'Ivory', 'code' => '#F5F2EB'],
            ['name' => 'Charcoal', 'code' => '#262626'],
            ['name' => 'Midnight Navy', 'code' => '#1D2939'],
        ];

        foreach ($colors as $color) {
            if (!DB::table('colors')->where('code', $color['code'])->exists()) {
                DB::table('colors')->insert([
                    'name' => $color['name'],
                    'code' => $color['code'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // 3. Default Size Guides
        if (DB::table('size_guides')->count() === 0) {
            DB::table('size_guides')->insert([
                [
                    'name' => 'Tops & Knitwear',
                    'unit' => 'in',
                    'columns_json' => json_encode(['Size', 'Chest', 'Shoulder', 'Length']),
                    'rows_json' => json_encode([
                        ['S', '38', '17.0', '26.5'],
                        ['M', '40', '18.0', '27.5'],
                        ['L', '42', '19.0', '28.5'],
                        ['XL', '44', '20.0', '29.5'],
                    ]),
                    'fit_note' => 'Fits true to size with an easy boxy drape. Take your normal size.',
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Tailored Trousers',
                    'unit' => 'in',
                    'columns_json' => json_encode(['Size', 'Waist', 'Hip', 'Inseam']),
                    'rows_json' => json_encode([
                        ['28', '29', '37', '30.5'],
                        ['30', '31', '39', '31.0'],
                        ['32', '33', '41', '31.5'],
                        ['34', '35', '43', '32.0'],
                        ['36', '37', '45', '32.0'],
                    ]),
                    'fit_note' => 'Mid-rise tailored leg. Size up if between sizes.',
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        // 4. Craft Manifest Pillars
        if (DB::table('craft_pillars')->count() === 0) {
            DB::table('craft_pillars')->insert([
                [
                    'title' => 'Traceable Materials',
                    'description' => 'Certified organic cottons, extra-fine merino wool, and traceable European linens sourced from ethical mills.',
                    'icon' => 'las la-leaf',
                    'sort_order' => 1,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'Small-Batch Atelier',
                    'description' => 'Produced in limited runs by master patternmakers to eliminate overproduction and ensure lasting stitch integrity.',
                    'icon' => 'las la-cut',
                    'sort_order' => 2,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'Tailored Fit',
                    'description' => 'Architectural proportions tested across diverse silhouettes for effortless movement and timeless drape.',
                    'icon' => 'las la-ruler-combined',
                    'sort_order' => 3,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'Lifetime Care',
                    'description' => 'Complimentary 30-day exchanges and dedicated garment care guidance designed to extend every piece’s life.',
                    'icon' => 'las la-shield-alt',
                    'sort_order' => 4,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        // 5. Press Mentions
        if (DB::table('press_mentions')->count() === 0) {
            DB::table('press_mentions')->insert([
                ['publication_name' => 'VOGUE', 'sort_order' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['publication_name' => 'GQ', 'sort_order' => 2, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['publication_name' => "HARPER'S BAZAAR", 'sort_order' => 3, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['publication_name' => 'MONOCLE', 'sort_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 6. Default Editorial Business Settings
        $settings = [
            'top_announcement_text' => 'Complimentary Express Shipping on Orders Over $200',
            'hero_stats_json' => json_encode([
                ['value' => '100%', 'label' => 'Organic Materials'],
                ['value' => '30-Day', 'label' => 'Complimentary Returns'],
                ['value' => '4.9/5', 'label' => 'Client Rating'],
            ]),
            'archive_cta_title' => 'LOOKING FOR SOMETHING SPECIFIC?',
            'archive_cta_subtitle' => 'Explore our complete seasonal archive and atelier essentials.',
            'archive_cta_url' => '/search',
            'craft_section_title' => 'The Craft Manifest',
            'craft_section_subtitle' => 'Every garment is built with intention, precision, and enduring materials.',
            'newsletter_title' => 'Join The Atelier Circle',
            'newsletter_subtitle' => 'Receive private access to seasonal drops, archival releases, and atelier notes.',
            'product_trust_badges' => json_encode([
                ['icon' => 'las la-leaf', 'text' => 'Sustainably milled & traceable'],
                ['icon' => 'las la-sync-alt', 'text' => '30-Day complimentary exchanges'],
            ]),
        ];

        foreach ($settings as $type => $value) {
            if (!DB::table('business_settings')->where('type', $type)->exists()) {
                DB::table('business_settings')->insert([
                    'type' => $type,
                    'value' => $value,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
