<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'key' => 'hero',
                'name' => 'Hero',
                'eyebrow' => 'All-in-one rider service across Karachi',
                'heading' => "Need Something Delivered? We've Got You Covered!",
                'content' => 'From food and documents to parcels and everyday essentials, GetRider makes delivery simple, convenient, and reliable across Karachi.',
                'image_alt' => 'GetRider delivery rider on a motorbike in Karachi',
                'primary_button_label' => 'Book a Rider',
                'secondary_button_label' => 'Call Now',
            ],
            [
                'key' => 'about',
                'name' => 'About GetRider',
                'eyebrow' => 'About GetRider',
                'heading' => 'Your all-in-one delivery partner in Karachi',
                'content' => "GetRider is your all-in-one delivery partner in Karachi. Whether you need to send food, documents, office files, parcels, shopping items, or personal belongings, our riders help you get your deliveries where they need to be.\n\nWe aim to make everyday deliveries easier by connecting customers and businesses with convenient rider services.",
                'image_alt' => 'GetRider rider handing over a delivery',
                'items' => [
                    ['icon' => 'users', 'title' => 'For individuals', 'description' => 'Send personal items, gifts and belongings across the city.'],
                    ['icon' => 'store', 'title' => 'For restaurants & home chefs', 'description' => 'Food deliveries carried in dedicated food bags.'],
                    ['icon' => 'briefcase', 'title' => 'For offices & businesses', 'description' => 'Documents, files and customer deliveries handled for you.'],
                ],
            ],
            [
                'key' => 'services',
                'name' => 'Our Services (heading)',
                'eyebrow' => 'Our Services',
                'heading' => 'One rider service for everything you need delivered',
                'content' => 'Food, files, parcels or shopping — tell us what needs to go where, and a GetRider rider will pick it up and drop it off across Karachi.',
            ],
            [
                'key' => 'how_it_works',
                'name' => 'How It Works',
                'eyebrow' => 'How It Works',
                'heading' => 'Book a rider in four simple steps',
                'content' => 'No apps or sign-ups needed. Just message or call us.',
                'items' => [
                    ['icon' => 'message', 'title' => 'Contact Us', 'description' => 'Contact GetRider on WhatsApp or by phone to request a delivery.'],
                    ['icon' => 'clipboard', 'title' => 'Share Details', 'description' => 'Provide the pickup location, destination, and item details.'],
                    ['icon' => 'bike', 'title' => 'Rider Pickup', 'description' => 'A rider collects the item from the sender.'],
                    ['icon' => 'check-circle', 'title' => 'Delivery Completed', 'description' => 'The rider delivers the item to the intended receiver.'],
                ],
            ],
            [
                'key' => 'why_choose_us',
                'name' => 'Why Choose GetRider',
                'eyebrow' => 'Why Choose GetRider?',
                'heading' => 'A simpler way to get things delivered',
                'content' => 'Whether it is a lunch order, an office file or a gift, GetRider gives you one easy number to call.',
                'items' => [
                    ['icon' => 'layers', 'title' => 'Multiple Delivery Options', 'description' => 'Food, documents, parcels, shopping and more — one service for all of it.'],
                    ['icon' => 'route', 'title' => 'Convenient Pickup and Drop-off', 'description' => 'We collect from the sender and deliver to the receiver, door to door.'],
                    ['icon' => 'bag', 'title' => 'Dedicated Food Delivery Bags', 'description' => 'Riders carry dedicated food bags so meals travel properly.'],
                    ['icon' => 'briefcase', 'title' => 'Personal & Business Deliveries', 'description' => 'Suitable for individuals, home chefs, restaurants, shops and offices.'],
                    ['icon' => 'message', 'title' => 'Easy Booking via WhatsApp or Phone', 'description' => 'Book in a quick message or call — no app to download.'],
                    ['icon' => 'city', 'title' => 'Serving Karachi', 'description' => 'A local rider service for deliveries across Karachi.'],
                ],
            ],
            [
                'key' => 'testimonials',
                'name' => 'Testimonials (heading)',
                'eyebrow' => 'Testimonials',
                'heading' => 'What our customers say',
                'content' => null,
            ],
            [
                'key' => 'cta',
                'name' => 'Call to Action',
                'eyebrow' => null,
                'heading' => 'Whatever You Need Delivered, GetRider Is Ready!',
                'content' => 'From food and documents to parcels and everyday essentials, let us handle your delivery.',
                'primary_button_label' => 'Book a Rider on WhatsApp',
                'secondary_button_label' => 'Call 0312 3333949',
            ],
            [
                'key' => 'contact',
                'name' => 'Contact Us',
                'eyebrow' => 'Contact Us',
                'heading' => 'Get in touch with GetRider',
                'content' => 'For the fastest booking, message us on WhatsApp or call. For anything else, send us a message and our team will get back to you.',
            ],
        ];

        foreach ($sections as $order => $section) {
            HomepageSection::firstOrCreate(['key' => $section['key']], [
                ...$section,
                'is_active' => true,
                'sort_order' => $order + 1,
            ]);
        }
    }
}
