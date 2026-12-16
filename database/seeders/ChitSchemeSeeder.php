<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChitScheme;

class ChitSchemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schemes = [
            [
                'plan_code' => 'plan_1',
                'name' => 'Plan 1 - ₹333',
                'monthly_amount' => 333.00,
                'total_months' => 8,
                'total_amount' => 2664.00,
                'bonus_amount' => 336.00,
                'total_benefit' => 3000.00,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'plan_code' => 'plan_2',
                'name' => 'Plan 2 - ₹555',
                'monthly_amount' => 555.00,
                'total_months' => 8,
                'total_amount' => 4440.00,
                'bonus_amount' => 560.00,
                'total_benefit' => 5000.00,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'plan_code' => 'plan_3',
                'name' => 'Plan 3 - ₹888',
                'monthly_amount' => 888.00,
                'total_months' => 8,
                'total_amount' => 7104.00,
                'bonus_amount' => 896.00,
                'total_benefit' => 8000.00,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'plan_code' => 'plan_4',
                'name' => 'Plan 4 - ₹1,333',
                'monthly_amount' => 1333.00,
                'total_months' => 8,
                'total_amount' => 10664.00,
                'bonus_amount' => 1336.00,
                'total_benefit' => 12000.00,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'plan_code' => 'plan_5',
                'name' => 'Plan 5 - ₹1,666',
                'monthly_amount' => 1666.00,
                'total_months' => 8,
                'total_amount' => 13328.00,
                'bonus_amount' => 1672.00,
                'total_benefit' => 15000.00,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'plan_code' => 'plan_6',
                'name' => 'Plan 6 - ₹1,888',
                'monthly_amount' => 1888.00,
                'total_months' => 8,
                'total_amount' => 15104.00,
                'bonus_amount' => 1896.00,
                'total_benefit' => 17000.00,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($schemes as $scheme) {
            \App\Models\ChitScheme::updateOrCreate(
                ['plan_code' => $scheme['plan_code']],
                $scheme
            );
        }
    }
}

