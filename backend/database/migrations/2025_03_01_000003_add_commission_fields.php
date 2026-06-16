<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::table('businesses', function (Blueprint $table) {
            $table->string('stripe_account_id')->nullable();
            $table->decimal('commission_rate', 5, 2)->default(10.00); // percentage
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('platform_fee', 10, 2)->default(0);
            $table->string('connected_account_id')->nullable();
        });
    }
    public function down() {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropColumn(['stripe_account_id', 'commission_rate']);
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['platform_fee', 'connected_account_id']);
        });
    }
};
