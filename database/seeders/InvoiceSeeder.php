<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoiceSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('invoices')->insert([
            [
                'id'             => 1,
                'user_id'        => 2,
                'transaction_id' => 1,
                'invoice_number' => 'INV-66ED0A2FE4C6E',
                'invoice_date'   => '2024-09-20 05:37:51',
                'total_amount'   => 6885.00,
                'currency'       => 'eur',
                'status'         => 'paid',
                'notes'          => 'Cart Checkout',
                'created_at'     => '2024-09-19 23:37:51',
                'updated_at'     => '2024-09-19 23:37:51',
                'deleted_at'     => null,
            ],
        ]);
    }
}
