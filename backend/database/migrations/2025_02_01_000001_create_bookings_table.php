<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('asset_id')->constrained('tour_assets');
            $table->date('check_in');
            $table->date('check_out')->nullable();
            $table->integer('guests')->default(1);
            $table->decimal('total_price', 10,2);
            $table->string('status')->default('pending');
            $table->string('payment_method')->nullable(); // stripe, khalti, esewa
            $table->string('payment_id')->nullable();
            $table->text('special_requests')->nullable();
            $table->string('booking_ref')->unique();
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('bookings'); }
};
