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
        if (!Schema::hasTable('size_guides')) {
            Schema::create('size_guides', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name', 120);
                $table->string('unit', 10)->default('in');
                $table->json('columns_json');
                $table->json('rows_json');
                $table->text('fit_note')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lookbooks')) {
            Schema::create('lookbooks', function (Blueprint $table) {
                $table->increments('id');
                $table->string('eyebrow_text', 120)->nullable();
                $table->string('title', 200);
                $table->text('subtitle')->nullable();
                $table->string('image', 255);
                $table->text('quote_text')->nullable();
                $table->string('quote_author', 120)->nullable();
                $table->string('hint_text', 255)->nullable()->default('Hover or click hotspots to inspect individual garments');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lookbook_hotspots')) {
            Schema::create('lookbook_hotspots', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('lookbook_id')->index();
                $table->integer('product_id')->index();
                $table->integer('hotspot_number')->default(1);
                $table->decimal('x_percent', 5, 2);
                $table->decimal('y_percent', 5, 2);
                $table->string('custom_label', 120)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('craft_pillars')) {
            Schema::create('craft_pillars', function (Blueprint $table) {
                $table->increments('id');
                $table->string('title', 120);
                $table->text('description');
                $table->string('icon', 100)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('press_mentions')) {
            Schema::create('press_mentions', function (Blueprint $table) {
                $table->increments('id');
                $table->string('publication_name', 100);
                $table->string('logo', 255)->nullable();
                $table->text('quote')->nullable();
                $table->string('article_url', 500)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('press_mentions');
        Schema::dropIfExists('craft_pillars');
        Schema::dropIfExists('lookbook_hotspots');
        Schema::dropIfExists('lookbooks');
        Schema::dropIfExists('size_guides');
    }
};
