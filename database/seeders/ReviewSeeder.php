<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('reviews')->insert([
            [
                'id'         => 1,
                'user_id'    => 2,
                'product_id' => 6,
                'rating'     => 5,
                'review'     => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry.",
                'status'     => 'public',
                'created_at' => '2024-09-13 06:13:12',
                'updated_at' => '2024-09-13 06:13:12',
            ],
            [
                'id'         => 2,
                'user_id'    => 2,
                'product_id' => 5,
                'rating'     => 4,
                'review'     => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry.",
                'status'     => 'public',
                'created_at' => '2024-09-13 06:13:36',
                'updated_at' => '2024-09-13 06:13:36',
            ],
            [
                'id'         => 3,
                'user_id'    => 2,
                'product_id' => 4,
                'rating'     => 3,
                'review'     => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry.",
                'status'     => 'public',
                'created_at' => '2024-09-13 06:13:56',
                'updated_at' => '2024-09-13 06:13:56',
            ],
            [
                'id'         => 4,
                'user_id'    => 2,
                'product_id' => 3,
                'rating'     => 2,
                'review'     => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry.",
                'status'     => 'public',
                'created_at' => '2024-09-13 06:14:19',
                'updated_at' => '2024-09-13 06:14:19',
            ],
            [
                'id'         => 5,
                'user_id'    => 2,
                'product_id' => 2,
                'rating'     => 1,
                'review'     => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry.",
                'status'     => 'public',
                'created_at' => '2024-09-13 06:14:39',
                'updated_at' => '2024-09-13 06:14:39',
            ],
            [
                'id'         => 6,
                'user_id'    => 2,
                'product_id' => 1,
                'rating'     => 0,
                'review'     => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry.",
                'status'     => 'public',
                'created_at' => '2024-09-13 06:15:00',
                'updated_at' => '2024-09-13 06:15:00',
            ],
        ]);
    }
}
