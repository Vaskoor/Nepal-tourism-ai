<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // hotel, restaurant, trekking, homestay, hostel, tour_operator
            $table->foreignId('owner_id')->constrained('users');
            $table->string('status')->default('pending');
            $table->json('location')->nullable();
            $table->decimal('rating_avg', 2,1)->default(0);
            $table->integer('rating_count')->default(0);
            $table->string('sponsored_tier')->nullable(); // basic, featured, premium
            $table->json('contact_info');
            $table->timestamps();
        });
        Schema::create('tour_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained();
            $table->string('asset_type'); // hotel, restaurant, trek, attraction, package
            $table->string('name');
            $table->text('description');
            $table->json('embedding', 384)->nullable(); // pgvector
            $table->decimal('price', 10,2)->nullable();
            $table->json('amenities')->nullable();
            $table->json('location')->nullable();
            $table->float('popularity_score')->default(0);
            $table->float('freshness_score')->default(0);
            $table->timestamps();
        });
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('tour_asset_id')->constrained();
            $table->integer('rating');
            $table->text('comment');
            $table->boolean('verified')->default(false);
            $table->boolean('ai_moderated')->default(false);
            $table->timestamps();
        });
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained();
            $table->string('type'); // basic_listing, featured, homepage, chatbot, category, keyword
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('budget', 10,2);
            $table->integer('impressions_bought');
            $table->integer('impressions_served')->default(0);
            $table->integer('clicks')->default(0);
            $table->float('ctr')->default(0);
            $table->json('keywords')->nullable();
            $table->timestamps();
        });
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('country');
            $table->decimal('budget', 10,2)->nullable();
            $table->date('travel_start')->nullable();
            $table->date('travel_end')->nullable();
            $table->string('destination');
            $table->integer('group_size')->default(1);
            $table->foreignId('business_id')->constrained();
            $table->string('status')->default('new');
            $table->timestamps();
        });
        Schema::create('itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->integer('days');
            $table->json('preferences'); // budget, travel_style, interests, season
            $table->json('generated_plan');
            $table->timestamps();
        });
        Schema::create('chat_logs', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->text('user_message');
            $table->text('bot_response');
            $table->json('sponsored_ids')->nullable();
            $table->timestamps();
        });
        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type'); // search, click, conversion, view
            $table->foreignId('user_id')->nullable()->constrained();
            $table->foreignId('business_id')->nullable()->constrained();
            $table->foreignId('ad_id')->nullable()->constrained();
            $table->json('metadata');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('chat_logs');
        Schema::dropIfExists('itineraries');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('ads');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('tour_assets');
        Schema::dropIfExists('businesses');
    }
};
