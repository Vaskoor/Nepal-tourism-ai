<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::table('leads', function (Blueprint $table) {
            $table->boolean('is_premium')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('paid_by_business_id')->nullable()->constrained('businesses');
        });
        Schema::create('lead_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained();
            $table->foreignId('business_id')->constrained();
            $table->decimal('amount_paid', 10, 2);
            $table->string('stripe_payment_id')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('lead_purchases');
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['is_premium', 'paid_at', 'paid_by_business_id']);
        });
    }
};
