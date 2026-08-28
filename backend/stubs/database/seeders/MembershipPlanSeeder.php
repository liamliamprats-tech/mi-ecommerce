<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MembershipPlan;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name' => 'FREE', 'slug' => 'free', 'price' => 0, 'period' => 'one_time', 'benefits' => json_encode([])],
            ['name' => 'BASIC', 'slug' => 'basic', 'price' => 9.99, 'period' => 'monthly', 'benefits' => json_encode(['discount' => '5%'])],
        ];

        foreach ($plans as $p) {
            MembershipPlan::firstOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
