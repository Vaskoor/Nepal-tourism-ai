<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::table('users', function (Blueprint $table) {
            $table->json('preferences')->nullable();
            $table->json('favorites')->nullable();
            $table->boolean('email_alerts')->default(true);
        });
        Schema::create('user_searches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('query');
            $table->timestamps();
        });
        Schema::create('user_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('asset_id')->constrained('tour_assets');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('user_favorites');
        Schema::dropIfExists('user_searches');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['preferences', 'favorites', 'email_alerts']);
        });
    }
};
