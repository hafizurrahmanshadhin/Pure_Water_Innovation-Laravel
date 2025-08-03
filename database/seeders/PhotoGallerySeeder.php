<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhotoGallerySeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        DB::table('photo_galleries')->insert([
            ['id' => 1, 'product_id' => 1, 'contact_id' => null, 'image' => 'frontend/images/private-use-2.png', 'status' => 'active', 'created_at' => '2024-09-12 05:51:29', 'updated_at' => '2024-09-12 05:51:29', 'deleted_at' => null],
            ['id' => 2, 'product_id' => 1, 'contact_id' => null, 'image' => 'frontend/images/private-use-2.png', 'status' => 'active', 'created_at' => '2024-09-12 05:51:29', 'updated_at' => '2024-09-12 05:51:29', 'deleted_at' => null],
            ['id' => 3, 'product_id' => 1, 'contact_id' => null, 'image' => 'frontend/images/private-use-2.png', 'status' => 'active', 'created_at' => '2024-09-12 05:51:29', 'updated_at' => '2024-09-12 05:51:29', 'deleted_at' => null],
            ['id' => 4, 'product_id' => 2, 'contact_id' => null, 'image' => 'frontend/images/shopItem2.png', 'status' => 'active', 'created_at' => '2024-09-12 05:53:53', 'updated_at' => '2024-09-12 05:53:53', 'deleted_at' => null],
            ['id' => 5, 'product_id' => 2, 'contact_id' => null, 'image' => 'frontend/images/shopItem2.png', 'status' => 'active', 'created_at' => '2024-09-12 05:53:53', 'updated_at' => '2024-09-12 05:53:53', 'deleted_at' => null],
            ['id' => 6, 'product_id' => 2, 'contact_id' => null, 'image' => 'frontend/images/shopItem2.png', 'status' => 'active', 'created_at' => '2024-09-12 05:53:53', 'updated_at' => '2024-09-12 05:53:53', 'deleted_at' => null],
            ['id' => 7, 'product_id' => 3, 'contact_id' => null, 'image' => 'frontend/images/private-use-5.png', 'status' => 'active', 'created_at' => '2024-09-12 05:55:55', 'updated_at' => '2024-09-12 05:55:55', 'deleted_at' => null],
            ['id' => 8, 'product_id' => 3, 'contact_id' => null, 'image' => 'frontend/images/private-use-5.png', 'status' => 'active', 'created_at' => '2024-09-12 05:55:55', 'updated_at' => '2024-09-12 05:55:55', 'deleted_at' => null],
            ['id' => 9, 'product_id' => 3, 'contact_id' => null, 'image' => 'frontend/images/private-use-5.png', 'status' => 'active', 'created_at' => '2024-09-12 05:55:55', 'updated_at' => '2024-09-12 05:55:55', 'deleted_at' => null],
            ['id' => 10, 'product_id' => 4, 'contact_id' => null, 'image' => 'frontend/images/private-use-4.png', 'status' => 'active', 'created_at' => '2024-09-12 05:56:52', 'updated_at' => '2024-09-12 05:56:52', 'deleted_at' => null],
            ['id' => 11, 'product_id' => 4, 'contact_id' => null, 'image' => 'frontend/images/private-use-4.png', 'status' => 'active', 'created_at' => '2024-09-12 05:56:52', 'updated_at' => '2024-09-12 05:56:52', 'deleted_at' => null],
            ['id' => 12, 'product_id' => 4, 'contact_id' => null, 'image' => 'frontend/images/private-use-4.png', 'status' => 'active', 'created_at' => '2024-09-12 05:56:52', 'updated_at' => '2024-09-12 05:56:52', 'deleted_at' => null],
            ['id' => 13, 'product_id' => 5, 'contact_id' => null, 'image' => 'frontend/images/private-use-3.png', 'status' => 'active', 'created_at' => '2024-09-12 05:58:37', 'updated_at' => '2024-09-12 05:58:37', 'deleted_at' => null],
            ['id' => 14, 'product_id' => 5, 'contact_id' => null, 'image' => 'frontend/images/private-use-3.png', 'status' => 'active', 'created_at' => '2024-09-12 05:58:37', 'updated_at' => '2024-09-12 05:58:37', 'deleted_at' => null],
            ['id' => 15, 'product_id' => 5, 'contact_id' => null, 'image' => 'frontend/images/private-use-3.png', 'status' => 'active', 'created_at' => '2024-09-12 05:58:37', 'updated_at' => '2024-09-12 05:58:37', 'deleted_at' => null],
            ['id' => 16, 'product_id' => 6, 'contact_id' => null, 'image' => 'frontend/images/private-use-6.png', 'status' => 'active', 'created_at' => '2024-09-12 05:59:40', 'updated_at' => '2024-09-12 05:59:40', 'deleted_at' => null],
            ['id' => 17, 'product_id' => 6, 'contact_id' => null, 'image' => 'frontend/images/private-use-6.png', 'status' => 'active', 'created_at' => '2024-09-12 05:59:40', 'updated_at' => '2024-09-12 05:59:40', 'deleted_at' => null],
            ['id' => 18, 'product_id' => 6, 'contact_id' => null, 'image' => 'frontend/images/private-use-6.png', 'status' => 'active', 'created_at' => '2024-09-12 05:59:40', 'updated_at' => '2024-09-12 05:59:40', 'deleted_at' => null],
            ['id' => 19, 'product_id' => 7, 'contact_id' => null, 'image' => 'frontend/images/property-1.png', 'status' => 'active', 'created_at' => '2024-09-12 06:09:48', 'updated_at' => '2024-09-12 06:09:48', 'deleted_at' => null],
            ['id' => 20, 'product_id' => 7, 'contact_id' => null, 'image' => 'frontend/images/property-1.png', 'status' => 'active', 'created_at' => '2024-09-12 06:09:48', 'updated_at' => '2024-09-12 06:09:48', 'deleted_at' => null],
            ['id' => 21, 'product_id' => 7, 'contact_id' => null, 'image' => 'frontend/images/property-1.png', 'status' => 'active', 'created_at' => '2024-09-12 06:09:48', 'updated_at' => '2024-09-12 06:09:48', 'deleted_at' => null],
            ['id' => 22, 'product_id' => 8, 'contact_id' => null, 'image' => 'frontend/images/property-2.png', 'status' => 'active', 'created_at' => '2024-09-12 06:09:48', 'updated_at' => '2024-09-12 06:09:48', 'deleted_at' => null],
            ['id' => 23, 'product_id' => 8, 'contact_id' => null, 'image' => 'frontend/images/property-2.png', 'status' => 'active', 'created_at' => '2024-09-12 06:09:48', 'updated_at' => '2024-09-12 06:09:48', 'deleted_at' => null],
            ['id' => 24, 'product_id' => 8, 'contact_id' => null, 'image' => 'frontend/images/property-2.png', 'status' => 'active', 'created_at' => '2024-09-12 06:09:48', 'updated_at' => '2024-09-12 06:09:48', 'deleted_at' => null],
            ['id' => 25, 'product_id' => 9, 'contact_id' => null, 'image' => 'frontend/images/property-3.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 26, 'product_id' => 9, 'contact_id' => null, 'image' => 'frontend/images/property-3.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 27, 'product_id' => 9, 'contact_id' => null, 'image' => 'frontend/images/property-3.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 28, 'product_id' => 10, 'contact_id' => null, 'image' => 'frontend/images/blue-water-splashed1.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 29, 'product_id' => 10, 'contact_id' => null, 'image' => 'frontend/images/blue-water-splashed1.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 30, 'product_id' => 10, 'contact_id' => null, 'image' => 'frontend/images/blue-water-splashed1.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 31, 'product_id' => null, 'contact_id' => 1, 'image' => 'frontend/images/private-use-2.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 32, 'product_id' => null, 'contact_id' => 1, 'image' => 'frontend/images/private-use-2.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 33, 'product_id' => null, 'contact_id' => 1, 'image' => 'frontend/images/private-use-2.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 34, 'product_id' => null, 'contact_id' => 2, 'image' => 'frontend/images/private-use-4.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 35, 'product_id' => null, 'contact_id' => 2, 'image' => 'frontend/images/private-use-4.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 36, 'product_id' => null, 'contact_id' => 2, 'image' => 'frontend/images/private-use-4.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 37, 'product_id' => null, 'contact_id' => 3, 'image' => 'frontend/images/private-use-6.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 38, 'product_id' => null, 'contact_id' => 3, 'image' => 'frontend/images/private-use-6.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
            ['id' => 39, 'product_id' => null, 'contact_id' => 3, 'image' => 'frontend/images/private-use-6.png', 'status' => 'active', 'created_at' => '2024-09-12 06:11:54', 'updated_at' => '2024-09-12 06:11:54', 'deleted_at' => null],
        ]);
    }
}
