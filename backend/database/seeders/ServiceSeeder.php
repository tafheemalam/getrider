<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Food Delivery',
                'icon' => 'utensils',
                'short_description' => 'Restaurant orders, homemade food and food business deliveries — carried in dedicated food delivery bags.',
                'description' => 'Whether you run a restaurant, cook from home or just want a meal sent to family, our riders pick up and deliver food orders across Karachi using dedicated food delivery bags.',
                'features' => ['Restaurant orders', 'Homemade food', 'Food business deliveries', 'Dedicated food delivery bags'],
                'whatsapp_message' => 'Hello GetRider, I would like to book a rider for a food delivery. Please share the booking process.',
            ],
            [
                'title' => 'Documents & Office Files',
                'icon' => 'file-text',
                'short_description' => 'Office documents, folders, business paperwork and important files, picked up and delivered.',
                'description' => 'Send office documents, folders and paperwork between offices, clients, banks or homes without leaving your desk.',
                'features' => ['Office documents', 'Folders', 'Business paperwork', 'Important files'],
                'whatsapp_message' => 'Hello GetRider, I would like to send documents / office files. Please share the booking process.',
            ],
            [
                'title' => 'Parcel & Package Delivery',
                'icon' => 'package',
                'short_description' => 'Small parcels, personal packages, gifts and other items delivered within Karachi.',
                'description' => 'From a small parcel to a gift for a loved one, a GetRider rider collects it from you and delivers it to the receiver.',
                'features' => ['Small parcels', 'Personal packages', 'Gifts and other items'],
                'whatsapp_message' => 'Hello GetRider, I would like to send a parcel. Please share the booking process.',
            ],
            [
                'title' => 'Shopping & Essentials',
                'icon' => 'shopping-bag',
                'short_description' => 'Shopping items, everyday essentials and purchased goods brought to your door.',
                'description' => 'Bought something from a shop or market? Our riders can collect your purchased goods and everyday essentials and bring them to you.',
                'features' => ['Shopping items', 'Everyday essentials', 'Purchased goods'],
                'whatsapp_message' => 'Hello GetRider, I need a rider for a shopping / essentials delivery. Please share the booking process.',
            ],
            [
                'title' => 'Business & Commercial Deliveries',
                'icon' => 'briefcase',
                'short_description' => 'Business-to-customer and office-to-office deliveries, plus delivery support for small businesses.',
                'description' => 'Online sellers, shops and offices can rely on GetRider for customer deliveries and office-to-office runs. Contact us to discuss regular delivery support.',
                'features' => ['Business-to-customer deliveries', 'Office-to-office deliveries', 'Small business delivery support'],
                'whatsapp_message' => 'Hello GetRider, I would like to discuss business deliveries. Please share the details.',
            ],
            [
                'title' => 'Personal Rider Services',
                'icon' => 'bike',
                'short_description' => 'Send permissible items from one location to another with convenient pickup and drop-off.',
                'description' => 'Need something moved from one place to another? Book a personal rider for convenient pickup and drop-off of permissible items anywhere in Karachi.',
                'features' => ['Send permissible items from one location to another', 'Convenient pickup and drop-off services'],
                'whatsapp_message' => 'Hello GetRider, I would like to book a personal rider for a pickup and drop-off. Please share the booking process.',
            ],
        ];

        foreach ($services as $order => $service) {
            if (Service::where('title', $service['title'])->exists()) {
                continue;
            }

            Service::create([
                ...$service,
                'button_label' => 'Book Now',
                'sort_order' => $order + 1,
                'is_active' => true,
            ]);
        }
    }
}
