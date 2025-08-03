<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('transactions')->insert([
            [
                'id'             => 1,
                'user_id'        => 2,
                'transaction_id' => 'cs_test_b1uEg7ouYLXA9tf1b5pvY1aOus4APlW4xZV3HAElHAd7iFT53qv4f5okt1',
                'amount'         => 6885.00,
                'currency'       => 'eur',
                'payment_status' => 'paid',
                'payment_method' => 'card',
                'name'           => 'Cart Checkout',
                'status'         => 'active',
                'created_at'     => '2024-09-19 23:37:51',
                'updated_at'     => '2024-09-19 23:37:51',
                'deleted_at'     => null,
            ],
        ]);
    }
}
