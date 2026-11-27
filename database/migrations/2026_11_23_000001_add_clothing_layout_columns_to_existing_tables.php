<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'subtitle')) {
                $table->string('subtitle', 255)->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'short_description')) {
                $table->text('short_description')->nullable()->after('subtitle');
            }
            if (!Schema::hasColumn('products', 'badge_text')) {
                $table->string('badge_text', 50)->nullable()->after('featured');
            }
            if (!Schema::hasColumn('products', 'is_eco_certified')) {
                $table->boolean('is_eco_certified')->default(false)->after('badge_text');
            }
            if (!Schema::hasColumn('products', 'is_new_arrival')) {
                $table->boolean('is_new_arrival')->default(false)->after('is_eco_certified');
            }
            if (!Schema::hasColumn('products', 'fabric_composition')) {
                $table->string('fabric_composition', 255)->nullable()->after('unit');
            }
            if (!Schema::hasColumn('products', 'fit_type')) {
                $table->string('fit_type', 100)->nullable()->after('fabric_composition');
            }
            if (!Schema::hasColumn('products', 'model_info')) {
                $table->string('model_info', 255)->nullable()->after('fit_type');
            }
            if (!Schema::hasColumn('products', 'care_instructions')) {
                $table->text('care_instructions')->nullable()->after('model_info');
            }
            if (!Schema::hasColumn('products', 'size_guide_id')) {
                $table->integer('size_guide_id')->nullable()->after('care_instructions');
            }
            if (!Schema::hasColumn('products', 'trust_badges')) {
                $table->json('trust_badges')->nullable()->after('size_guide_id');
            }
        });

        Schema::table('product_translations', function (Blueprint $table) {
            if (!Schema::hasColumn('product_translations', 'subtitle')) {
                $table->string('subtitle', 255)->nullable()->after('name');
            }
            if (!Schema::hasColumn('product_translations', 'short_description')) {
                $table->text('short_description')->nullable()->after('subtitle');
            }
        });

        Schema::table('product_stocks', function (Blueprint $table) {
            if (!Schema::hasColumn('product_stocks', 'image')) {
                $table->string('image', 255)->nullable()->after('qty');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'tagline')) {
                $table->string('tagline', 150)->nullable()->after('name');
            }
            if (!Schema::hasColumn('categories', 'is_curated')) {
                $table->boolean('is_curated')->default(false)->after('featured');
            }
        });

        Schema::table('category_translations', function (Blueprint $table) {
            if (!Schema::hasColumn('category_translations', 'tagline')) {
                $table->string('tagline', 150)->nullable()->after('name');
            }
        });

        Schema::table('sliders', function (Blueprint $table) {
            if (!Schema::hasColumn('sliders', 'eyebrow_text')) {
                $table->string('eyebrow_text', 120)->nullable()->after('id');
            }
            if (!Schema::hasColumn('sliders', 'title')) {
                $table->string('title', 255)->nullable()->after('eyebrow_text');
            }
            if (!Schema::hasColumn('sliders', 'subtitle')) {
                $table->text('subtitle')->nullable()->after('title');
            }
            if (!Schema::hasColumn('sliders', 'badge_text')) {
                $table->string('badge_text', 60)->nullable()->after('subtitle');
            }
            if (!Schema::hasColumn('sliders', 'cta_primary_text')) {
                $table->string('cta_primary_text', 80)->nullable()->after('link');
            }
            if (!Schema::hasColumn('sliders', 'cta_primary_url')) {
                $table->string('cta_primary_url', 500)->nullable()->after('cta_primary_text');
            }
            if (!Schema::hasColumn('sliders', 'cta_secondary_text')) {
                $table->string('cta_secondary_text', 80)->nullable()->after('cta_primary_url');
            }
            if (!Schema::hasColumn('sliders', 'cta_secondary_url')) {
                $table->string('cta_secondary_url', 500)->nullable()->after('cta_secondary_text');
            }
            if (!Schema::hasColumn('sliders', 'featured_product_id')) {
                $table->integer('featured_product_id')->nullable()->after('cta_secondary_url');
            }
            if (!Schema::hasColumn('sliders', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('published');
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
            }
            if (!Schema::hasColumn('reviews', 'reviewer_title')) {
                $table->string('reviewer_title', 120)->nullable()->after('comment');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $cols = array_filter([
                'subtitle', 'short_description', 'badge_text', 'is_eco_certified',
                'is_new_arrival', 'fabric_composition', 'fit_type', 'model_info',
                'care_instructions', 'size_guide_id', 'trust_badges',
            ], fn ($col) => Schema::hasColumn('products', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('product_translations', function (Blueprint $table) {
            $cols = array_filter(['subtitle', 'short_description'], fn ($col) => Schema::hasColumn('product_translations', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('product_stocks', function (Blueprint $table) {
            if (Schema::hasColumn('product_stocks', 'image')) {
                $table->dropColumn('image');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            $cols = array_filter(['tagline', 'is_curated'], fn ($col) => Schema::hasColumn('categories', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('category_translations', function (Blueprint $table) {
            if (Schema::hasColumn('category_translations', 'tagline')) {
                $table->dropColumn('tagline');
            }
        });

        Schema::table('sliders', function (Blueprint $table) {
            $cols = array_filter([
                'eyebrow_text', 'title', 'subtitle', 'badge_text',
                'cta_primary_text', 'cta_primary_url', 'cta_secondary_text',
                'cta_secondary_url', 'featured_product_id', 'sort_order',
            ], fn ($col) => Schema::hasColumn('sliders', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            $cols = array_filter(['is_featured', 'reviewer_title'], fn ($col) => Schema::hasColumn('reviews', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
