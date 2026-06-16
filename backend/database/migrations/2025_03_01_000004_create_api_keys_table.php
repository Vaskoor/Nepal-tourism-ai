<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::create('api_keys', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('key')->unique();
            $table->string('secret')->unique();
            $table->string('tier')->default('free'); // free, basic, pro, enterprise
            $table->integer('rate_limit_per_minute')->default(60);
            $table->integer('monthly_request_limit')->default(10000);
            $table->integer('requests_used')->default(0);
            $table->date('reset_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('api_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('api_key_id')->constrained();
            $table->string('endpoint');
            $table->integer('response_code');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('api_usage_logs');
        Schema::dropIfExists('api_keys');
    }
};
