<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutUsSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('about_us')->insert([
            'id'           => 1,
            'name'         => 'Cameron Williamson',
            'signature'    => null,
            'company_name' => 'Cameron Williamson',
            'designation'  => 'Producer of Company',
            'image'        => 'frontend/images/nr--Ceo--photo.png',
            'description'  => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p><p>&nbsp;</p><ul><li><strong>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</strong></li><li><strong>when an unknown printer took a galley of type and scrambled it to make a type specimen book.</strong></li><li><strong>It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</strong></li><li><strong>It was popularised in the 1960s with the release of Letraset sheets containing. Lorem Ipsum passages, and more recently with desktop publishing software like.</strong></li></ul>',
            'created_at'   => '2024-09-10 21:48:55',
            'updated_at'   => '2024-09-10 22:38:26',
            'deleted_at'   => null,
        ]);
    }
}
