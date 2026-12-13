<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Safe to run more than once: existing rows are never overwritten,
     * so the owner's edits survive a re-seed.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingSeeder::class,
            HomepageSectionSeeder::class,
            ServiceSeeder::class,
            TestimonialSeeder::class,
            SeoSettingSeeder::class,
        ]);
    }
}
