<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::table('tour_assets', function (Blueprint $table) {
            $table->integer('duration_days')->nullable();
            $table->string('difficulty')->nullable(); // easy, moderate, strenuous
            $table->integer('max_altitude')->nullable();
            $table->string('best_season')->nullable();
            $table->json('itinerary_daily')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('permit_requirements')->nullable();
        });
    }
    public function down() {
        Schema::table('tour_assets', function (Blueprint $table) {
            $table->dropColumn(['duration_days', 'difficulty', 'max_altitude', 'best_season', 'itinerary_daily', 'inclusions', 'exclusions', 'permit_requirements']);
        });
    }
};
