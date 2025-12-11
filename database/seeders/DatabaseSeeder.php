<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Info;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => '1gza6rSPt8kEhGAK',
            'email_verified_at' => '2025-07-08 00:00:00',
        ]);
        Info::create([
            'user_id' => 1,
            'title' => 'TITLE01',
            'body' => "TITLE01TITLE01TITLE01TITLE01TITLE01TITLE01\nTITLE01TITLE01TITLE01TITLE01TITLE01TITLE01\nTITLE01TITLE01TITLE01TITLE01TITLE01TITLE01\n",
        ]);
        Info::create([
            'user_id' => 1,
            'title' => 'TITLE02',
            'body' => "TITLE02TITLE02TITLE02TITLE02TITLE02TITLE02\nTITLE02TITLE02TITLE02TITLE02TITLE02TITLE02\nTITLE02TITLE02TITLE02TITLE02TITLE02TITLE02\n",
        ]);
        Info::create([
            'user_id' => 1,
            'title' => 'TITLE03',
            'body' => "TITLE03TITLE03TITLE03TITLE03TITLE03TITLE03\nTITLE03TITLE03TITLE03TITLE03TITLE03TITLE03\nTITLE03TITLE03TITLE03TITLE03TITLE03TITLE03\n",
        ]);
        Info::create([
            'user_id' => 1,
            'title' => 'TITLE04',
            'body' => "TITLE04TITLE04TITLE04TITLE04TITLE04TITLE04\nTITLE04TITLE04TITLE04TITLE04TITLE04TITLE04\nTITLE04TITLE04TITLE04TITLE04TITLE04TITLE04\n",
        ]);
        Info::create([
            'user_id' => 1,
            'title' => 'TITLE06',
            'body' => "TITLE06TITLE06TITLE06TITLE06TITLE06TITLE06\nTITLE06TITLE06TITLE06TITLE06TITLE06TITLE06\nTITLE06TITLE06TITLE06TITLE06TITLE06TITLE06\n",
        ]);
        Info::create([
            'user_id' => 1,
            'title' => 'TITLE07',
            'body' => "TITLE07TITLE07TITLE07TITLE07TITLE07TITLE07\nTITLE07TITLE07TITLE07TITLE07TITLE07TITLE07\nTITLE07TITLE07TITLE07TITLE07TITLE07TITLE07\n",
        ]);
    }
}
