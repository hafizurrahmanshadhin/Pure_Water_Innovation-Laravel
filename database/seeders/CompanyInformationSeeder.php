<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyInformationSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('company_information')->insert([
            [
                'id'                   => 1,
                'user_id'              => 2,
                'companyName'          => 'Pure Water Innovation',
                'firstName'            => 'Pure',
                'lastName'             => 'Water',
                'email'                => 'pure@water.com',
                'phone_number'         => '01911223344',
                'vat_id_number'        => '123456789',
                'city'                 => 'Dhaka',
                'postal_code'          => '1207',
                'house_address'        => 'Dhaka, Bangladesh',
                'special_instructions' => 'Welcome...',
                'status'               => 'active',
                'created_at'           => '2024-09-12 03:53:40',
                'updated_at'           => '2024-09-12 03:53:40',
                'deleted_at'           => null,
            ],
        ]);
    }
}
