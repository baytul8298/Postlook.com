<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductSizeMeasurementsAndOrderColumns extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('product_size_measurements')) {
            Schema::create('product_size_measurements', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('product_id')->index();
                $table->string('size_label', 50);
                $table->json('measurements_in')->nullable();
                $table->json('measurements_cm')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'size_chart_columns')) {
                $table->json('size_chart_columns')->nullable()->after('size_guide_id');
            }
            if (!Schema::hasColumn('products', 'size_chart_note')) {
                $table->string('size_chart_note', 255)->nullable()->after('size_chart_columns');
            }
        });

        Schema::table('order_details', function (Blueprint $table) {
            if (!Schema::hasColumn('order_details', 'size_measurements')) {
                $table->text('size_measurements')->nullable()->after('size_label');
            }
        });

        Schema::table('carts', function (Blueprint $table) {
            if (!Schema::hasColumn('carts', 'size_label')) {
                $table->string('size_label', 50)->nullable()->after('variation');
            }
            if (!Schema::hasColumn('carts', 'size_measurements')) {
                $table->text('size_measurements')->nullable()->after('size_label');
            }
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_size_measurements');

        Schema::table('products', function (Blueprint $table) {
            $cols = array_filter(['size_chart_columns', 'size_chart_note'], fn ($c) => Schema::hasColumn('products', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('order_details', function (Blueprint $table) {
            if (Schema::hasColumn('order_details', 'size_measurements')) {
                $table->dropColumn('size_measurements');
            }
        });

        Schema::table('carts', function (Blueprint $table) {
            $cols = array_filter(['size_label', 'size_measurements'], fn ($c) => Schema::hasColumn('carts', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
}
