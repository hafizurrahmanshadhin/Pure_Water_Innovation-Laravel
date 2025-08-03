<?php

namespace Database\Seeders;

use Database\Seeders\AboutUsSeeder;
use Database\Seeders\CompanyInformationSeeder;
use Database\Seeders\ContactSeeder;
use Database\Seeders\DynamicPageSeeder;
use Database\Seeders\FabricationTechnologySeeder;
use Database\Seeders\FAQSeeder;
use Database\Seeders\InvoiceSeeder;
use Database\Seeders\MissionItemSeeder;
use Database\Seeders\MissionSeeder;
use Database\Seeders\OrderSeeder;
use Database\Seeders\PartnerLevelSeeder;
use Database\Seeders\PhotoGallerySeeder;
use Database\Seeders\ProductDetailSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\ReviewSeeder;
use Database\Seeders\SocialMediaSeeder;
use Database\Seeders\SystemSettingSeeder;
use Database\Seeders\TransactionSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call([
            PartnerLevelSeeder::class,
            UserSeeder::class,
            CompanyInformationSeeder::class,
            AboutUsSeeder::class,
            MissionSeeder::class,
            MissionItemSeeder::class,
            FabricationTechnologySeeder::class,
            FAQSeeder::class,
            SystemSettingSeeder::class,
            SocialMediaSeeder::class,
            DynamicPageSeeder::class,
            ProductSeeder::class,
            ProductDetailSeeder::class,
            ReviewSeeder::class,
            TransactionSeeder::class,
            OrderSeeder::class,
            InvoiceSeeder::class,
            ContactSeeder::class,
            PhotoGallerySeeder::class,
        ]);
    }
}
