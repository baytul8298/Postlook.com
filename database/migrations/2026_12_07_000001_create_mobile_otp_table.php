<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMobileOtpTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('mobile_otp')) {
            Schema::create('mobile_otp', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('user_id')->nullable()->index();
                $table->string('phone', 20)->index();
                $table->integer('otp_code');
                $table->string('type', 30)->default('registration');
                $table->boolean('is_used')->default(false);
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mobile_otp');
    }
}
