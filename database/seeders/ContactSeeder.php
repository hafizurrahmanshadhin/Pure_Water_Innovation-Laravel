<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('contacts')->insert([
            [
                'id'                   => 1,
                'firstName'            => 'Edan',
                'lastName'             => 'Douglas',
                'email'                => 'zimipiv@mailinator.com',
                'phone_number'         => '+1 (791) 973-6844',
                'city'                 => 'Alias cupidatat moll',
                'postal_code'          => 'Optio voluptate por',
                'house_address'        => 'Quas voluptate bland',
                'user_type'            => 'Tenant',
                'property_consult'     => 'yes',
                'interested_in'        => '"[\"Stationary Solutions\", \"Solutions For The Entire Building\"]"',
                'problems'             => '"[\"Limescale\", \"Legionella\"]"',
                'appointment_schedule' => Carbon::create('2024', '09', '27', '00', '00', '00'),
                'notes'                => 'In ab dolorum est si',
                'status'               => 'active',
                'created_at'           => Carbon::create('2024', '09', '19', '23', '54', '03'),
                'updated_at'           => Carbon::create('2024', '09', '19', '23', '54', '03'),
                'deleted_at'           => null,
            ],
            [
                'id'                   => 2,
                'firstName'            => 'Kitra',
                'lastName'             => 'Pope',
                'email'                => 'xaman@mailinator.com',
                'phone_number'         => '+1 (562) 335-9091',
                'city'                 => 'Qui irure est vitae',
                'postal_code'          => 'Enim eiusmod sunt n',
                'house_address'        => 'Do qui hic sunt amet',
                'user_type'            => 'Owner',
                'property_consult'     => 'no',
                'interested_in'        => '"[\"Stationary Solutions\", \"Solutions For The Entire Building\"]"',
                'problems'             => '"[\"Water Pipes\"]"',
                'appointment_schedule' => Carbon::create('2024', '09', '23', '12', '23', '00'),
                'notes'                => 'Veritatis aut commod',
                'status'               => 'active',
                'created_at'           => Carbon::create('2024', '09', '20', '00', '07', '34'),
                'updated_at'           => Carbon::create('2024', '09', '20', '00', '07', '34'),
                'deleted_at'           => null,
            ],
            [
                'id'                   => 3,
                'firstName'            => 'Kenneth',
                'lastName'             => 'Mullins',
                'email'                => 'xupi@mailinator.com',
                'phone_number'         => '+1 (142) 372-4229',
                'city'                 => 'Porro perferendis ex',
                'postal_code'          => 'Temporibus do eos e',
                'house_address'        => 'Asperiores corrupti',
                'user_type'            => 'Property Manager',
                'property_consult'     => 'yes',
                'interested_in'        => '"[\"Stationary Solutions\", \"Solutions For The Entire Building\"]"',
                'problems'             => '"[\"Limescale\", \"Legionella\", \"Dirty Tap Water\", \"Water Pipes\"]"',
                'appointment_schedule' => Carbon::create('2024', '09', '27', '12', '23', '00'),
                'notes'                => 'Id autem quis sit bsda asdasd sad sad asd asdasdasd asd asda sa',
                'status'               => 'active',
                'created_at'           => Carbon::create('2024', '09', '20', '00', '48', '03'),
                'updated_at'           => Carbon::create('2024', '09', '20', '02', '09', '51'),
                'deleted_at'           => null,
            ],
        ]);
    }
}
