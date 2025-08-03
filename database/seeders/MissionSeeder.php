<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MissionSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('missions')->insert([
            [
                'id'          => 1,
                'image'       => 'frontend/images/nr--ourMissonPhoto.png',
                'description' => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s.</p>',
                'created_at'  => Carbon::parse('2024-09-10 23:28:36'),
                'updated_at'  => Carbon::parse('2024-09-10 23:28:36'),
            ],
        ]);
    }
}
