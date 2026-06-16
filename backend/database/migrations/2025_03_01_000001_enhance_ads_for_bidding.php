<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::table('ads', function (Blueprint $table) {
            $table->string('keyword')->nullable();              // targeted keyword
            $table->decimal('bid_amount', 10, 2)->default(0.01); // per click/impression
            $table->string('bid_type')->default('cpc');         // cpc, cpm
            $table->decimal('daily_budget', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_charged_at')->nullable();
        });
        Schema::create('ad_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')->constrained();
            $table->foreignId('business_id')->constrained();
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('unpaid');
            $table->string('invoice_no')->unique();
            $table->json('items')->nullable();
            $table->timestamps();
        });
        Schema::create('ad_bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')->constrained();
            $table->foreignId('business_id')->constrained();
            $table->decimal('bid_amount', 10, 2);
            $table->string('keyword');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('ad_bids');
        Schema::dropIfExists('ad_invoices');
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn(['keyword', 'bid_amount', 'bid_type', 'daily_budget', 'is_active', 'last_charged_at']);
        });
    }
};
