<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MissionItemSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('mission_items')->insert([
            [
                'id'                => 1,
                'mission_id'        => 1,
                'title'             => 'Water Purification and Filtration',
                'short_description' => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text.</p>',
                'created_at'        => Carbon::parse('2024-09-10 23:28:36'),
                'updated_at'        => Carbon::parse('2024-09-10 23:28:36'),
            ],
            [
                'id'                => 2,
                'mission_id'        => 1,
                'title'             => 'Sustainable Water Solutions',
                'short_description' => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text.</p>',
                'created_at'        => Carbon::parse('2024-09-10 23:28:36'),
                'updated_at'        => Carbon::parse('2024-09-10 23:28:36'),
            ],
            [
                'id'                => 3,
                'mission_id'        => 1,
                'title'             => 'Water Testing and Analysis',
                'short_description' => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text.</p>',
                'created_at'        => Carbon::parse('2024-09-10 23:28:36'),
                'updated_at'        => Carbon::parse('2024-09-10 23:28:36'),
            ],
        ]);
    }
}
