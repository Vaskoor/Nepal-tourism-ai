<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Business;
use App\Models\TourAsset;
use App\Models\Ad;
use App\Models\Lead;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Truncate tables to avoid duplicates
        DB::statement('TRUNCATE TABLE users CASCADE');
        DB::statement('TRUNCATE TABLE businesses CASCADE');
        DB::statement('TRUNCATE TABLE tour_assets CASCADE');
        DB::statement('TRUNCATE TABLE ads CASCADE');
        DB::statement('TRUNCATE TABLE leads CASCADE');
        DB::statement('TRUNCATE TABLE reviews CASCADE');

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        // Create sample users
        User::factory(10)->create();

        // Create businesses
        Business::factory(5)->create();

        // Create tour assets
        TourAsset::factory(20)->create();

        // Create ads
        Ad::factory(10)->create();

        // Create leads
        Lead::factory(20)->create();

        // Create reviews
        Review::factory(30)->create();
    }
}
