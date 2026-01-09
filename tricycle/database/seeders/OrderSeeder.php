<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        
        if ($users->count() > 0) {
            for ($i = 1; $i <= 10; $i++) {
                DB::table('orders')->insert([
                    'user_id' => $users->random()->id,
                    'total' => rand(50, 500),
                    'status' => ['pending', 'completed', 'cancelled'][rand(0, 2)],
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()
                ]);
            }
        }
    }
}