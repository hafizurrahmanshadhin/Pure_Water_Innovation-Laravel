<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerLevelSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('partner_levels')->insert([
            [
                'name'                => 'Bronze Partner',
                'min_units_sold'      => 0,
                'max_units_sold'      => 5,
                'discount_percentage' => 15,
                'status'              => 'active',
            ],
            [
                'name'                => 'Silver Partner',
                'min_units_sold'      => 6,
                'max_units_sold'      => 10,
                'discount_percentage' => 20,
                'status'              => 'active',
            ],
            [
                'name'                => 'Gold Partner',
                'min_units_sold'      => 11,
                'max_units_sold'      => 15,
                'discount_percentage' => 25,
                'status'              => 'active',
            ],
            [
                'name'                => 'Platinum Partner',
                'min_units_sold'      => 16,
                'max_units_sold'      => null,
                'discount_percentage' => 30,
                'status'              => 'active',
            ],
        ]);
    }
}
