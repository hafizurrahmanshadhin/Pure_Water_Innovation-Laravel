<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('system_settings')->insert([
            'id'             => 1,
            'title'          => 'PWI Headquarters',
            'address'        => 'Washington, NYC',
            'phone_number'   => '45678965962',
            'email'          => 'conumiug@mail.com',
            'system_name'    => 'Pure Water Innovation',
            'copyright_text' => 'The contents of this website are 2024 Copyright Pure Water Innovation',
            'logo'           => 'frontend/images/favicon.png',
            'favicon'        => 'frontend/images/favicon.png',
            'description'    => '<p><span style="color: rgb(69, 79, 91); font-family: Helvetica; font-size: 18px;">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s.</span><br></p>',
            'created_at'     => Carbon::now(),
            'updated_at'     => Carbon::now(),
            'deleted_at'     => null,
        ]);
    }
}
