<?php

namespace Database\Seeders;

use App\Models\SeoSetting;
use Illuminate\Database\Seeder;

class SeoSettingSeeder extends Seeder
{
    public function run(): void
    {
        SeoSetting::firstOrCreate(['page' => 'home'], [
            'meta_title' => 'GetRider | Rider & Delivery Service in Karachi',
            'meta_description' => 'GetRider is an all-in-one rider and delivery service in Karachi for food, documents, parcels, shopping and business deliveries. Book on WhatsApp or call.',
            'meta_keywords' => 'rider service in Karachi, delivery service in Karachi, food delivery rider Karachi, parcel delivery Karachi, document delivery service Karachi, same day delivery Karachi, pickup and drop service Karachi, courier and rider service Karachi, business delivery services Karachi',
            'og_title' => 'GetRider — Your Delivery Partner for Everything in Karachi',
            'og_description' => 'Food, documents, parcels, shopping and business deliveries across Karachi. Book a rider on WhatsApp or call 0312 3333949.',
            'robots' => 'index, follow',
        ]);
    }
}
