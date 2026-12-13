<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * Example entries only, seeded DISABLED so they never appear on the live
 * website as if they were real reviews. Replace them with genuine customer
 * feedback, then enable them in Admin → Testimonials.
 */
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        if (Testimonial::exists()) {
            return;
        }

        $samples = [
            ['name' => 'Sample — Home Chef', 'designation' => 'Replace with a real customer', 'message' => 'Example testimonial. Replace this text with genuine feedback from a home-based food business before enabling it.'],
            ['name' => 'Sample — Office Client', 'designation' => 'Replace with a real customer', 'message' => 'Example testimonial. Replace this text with genuine feedback from a business customer before enabling it.'],
            ['name' => 'Sample — Individual Customer', 'designation' => 'Replace with a real customer', 'message' => 'Example testimonial. Replace this text with genuine feedback from a customer before enabling it.'],
        ];

        foreach ($samples as $order => $sample) {
            Testimonial::create([...$sample, 'rating' => 5, 'sort_order' => $order + 1, 'is_active' => false]);
        }
    }
}
