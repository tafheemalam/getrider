<?php

/*
|--------------------------------------------------------------------------
| GetRider application configuration
|--------------------------------------------------------------------------
| Settings schema, icon whitelist and upload rules. Values that the owner
| edits live in the database (site_settings); this file only describes
| them, so the admin forms and validation are generated from one place.
*/

return [

    // Proxies whose X-Forwarded-* headers are trusted: comma-separated IPs, or * for any.
    'trusted_proxies' => env('TRUSTED_PROXIES', '127.0.0.1'),

    // Initial admin account used by the AdminUserSeeder.
    'admin' => [
        'name' => env('ADMIN_NAME', 'GetRider Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@getrider.pk'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // Roles available today. Add "editor" etc. here in later phases.
    'roles' => [
        'admin' => 'Administrator',
    ],

    // Frontend origin allowed by CORS when the React app runs on a separate host (dev).
    'frontend_url' => env('FRONTEND_URL', 'http://localhost:5173'),

    'uploads' => [
        'disk' => 'public',
        'image_max_kb' => 2048,
        'image_mimes' => 'jpg,jpeg,png,webp',
        'favicon_mimes' => 'png,ico',
        'favicon_max_kb' => 512,
        'max_width' => 1600, // larger images are downscaled and re-encoded as WebP
        'webp_quality' => 82,
    ],

    'contact' => [
        'per_minute' => (int) env('CONTACT_RATE_PER_MINUTE', 5),
        'per_day' => (int) env('CONTACT_RATE_PER_DAY', 20),
    ],

    'inquiry_statuses' => [
        'new' => 'New',
        'contacted' => 'Contacted',
        'resolved' => 'Resolved',
    ],

    // Icon names the admin may pick. Keep in sync with frontend/src/components/ui/Icon.jsx.
    'icons' => [
        'utensils' => 'Food / Utensils',
        'file-text' => 'Document',
        'folder' => 'Folder',
        'package' => 'Parcel / Package',
        'shopping-bag' => 'Shopping Bag',
        'building' => 'Office / Building',
        'bike' => 'Rider / Bike',
        'phone' => 'Phone',
        'message' => 'Chat / WhatsApp',
        'clipboard' => 'Details / Clipboard',
        'map-pin' => 'Location Pin',
        'route' => 'Route / Pickup & Drop',
        'check-circle' => 'Check / Completed',
        'layers' => 'Multiple Options',
        'bag' => 'Food Delivery Bag',
        'briefcase' => 'Business',
        'users' => 'People',
        'gift' => 'Gift',
        'store' => 'Store',
        'home' => 'Home',
        'shield' => 'Shield',
        'heart' => 'Heart',
        'star' => 'Star',
        'city' => 'City',
    ],

    /*
    | Site settings schema, grouped by admin screen.
    | type: string|text|email|url|tel|image|favicon|boolean
    */
    'settings' => [
        'general' => [
            'title' => 'General Settings',
            'fields' => [
                'company_name' => ['label' => 'Company name', 'type' => 'string', 'rules' => 'required|string|max:80', 'default' => 'GetRider'],
                'tagline' => ['label' => 'Tagline', 'type' => 'string', 'rules' => 'nullable|string|max:120', 'default' => 'Your Delivery Partner for Everything.'],
                'logo' => ['label' => 'Logo (leave empty to use the text logo)', 'type' => 'image', 'rules' => 'nullable', 'default' => null],
                'favicon' => ['label' => 'Favicon (PNG or ICO)', 'type' => 'favicon', 'rules' => 'nullable', 'default' => null],
                'phone' => ['label' => 'Phone number (as displayed)', 'type' => 'tel', 'rules' => 'required|string|max:30|regex:/^[0-9+\-\s()]+$/', 'default' => '0312 3333949'],
                'whatsapp_number' => ['label' => 'WhatsApp number (local or international format)', 'type' => 'tel', 'rules' => 'required|string|max:30|regex:/^[0-9+\-\s()]+$/', 'default' => '03123333949'],
                'email' => ['label' => 'Public email (optional)', 'type' => 'email', 'rules' => 'nullable|email:rfc|max:120', 'default' => null],
                'address' => ['label' => 'Address / location', 'type' => 'string', 'rules' => 'required|string|max:200', 'default' => 'Karachi, Pakistan'],
                'header_button_label' => ['label' => 'Header button label', 'type' => 'string', 'rules' => 'required|string|max:30', 'default' => 'Book a Rider'],
            ],
        ],
        'social' => [
            'title' => 'Social Media Links',
            'fields' => [
                'social_facebook' => ['label' => 'Facebook URL', 'type' => 'url', 'rules' => 'nullable|url:https,http|max:255', 'default' => null],
                'social_instagram' => ['label' => 'Instagram URL', 'type' => 'url', 'rules' => 'nullable|url:https,http|max:255', 'default' => null],
                'social_tiktok' => ['label' => 'TikTok URL', 'type' => 'url', 'rules' => 'nullable|url:https,http|max:255', 'default' => null],
                'social_x' => ['label' => 'X (Twitter) URL', 'type' => 'url', 'rules' => 'nullable|url:https,http|max:255', 'default' => null],
                'social_linkedin' => ['label' => 'LinkedIn URL', 'type' => 'url', 'rules' => 'nullable|url:https,http|max:255', 'default' => null],
                'social_youtube' => ['label' => 'YouTube URL', 'type' => 'url', 'rules' => 'nullable|url:https,http|max:255', 'default' => null],
            ],
        ],
        'footer' => [
            'title' => 'Footer',
            'fields' => [
                'footer_description' => ['label' => 'Footer description', 'type' => 'text', 'rules' => 'nullable|string|max:400', 'default' => 'GetRider is an all-in-one delivery and rider service in Karachi. Food, documents, parcels, shopping and more — picked up and delivered.'],
                'footer_phone' => ['label' => 'Footer phone (leave empty to use the main phone)', 'type' => 'tel', 'rules' => 'nullable|string|max:30|regex:/^[0-9+\-\s()]+$/', 'default' => null],
                'footer_email' => ['label' => 'Footer email (leave empty to use the main email)', 'type' => 'email', 'rules' => 'nullable|email:rfc|max:120', 'default' => null],
                'footer_address' => ['label' => 'Footer address (leave empty to use the main address)', 'type' => 'string', 'rules' => 'nullable|string|max:200', 'default' => null],
                'copyright_text' => ['label' => 'Copyright text ({year} is replaced with the current year)', 'type' => 'string', 'rules' => 'nullable|string|max:200', 'default' => '© {year} GetRider. All rights reserved.'],
            ],
        ],
        'config' => [
            'title' => 'General Configuration',
            'fields' => [
                'maps_embed_url' => ['label' => 'Google Maps embed URL (from Google Maps → Share → Embed a map → copy the src link, or use https://www.google.com/maps?q=YOUR+AREA&output=embed)', 'type' => 'url', 'rules' => ['nullable', 'url:https', 'max:1000', 'regex:#^https://(www\.|maps\.)?google\.com/maps(/embed)?\?#'], 'default' => 'https://www.google.com/maps?q=Karachi%2C%20Pakistan&z=11&output=embed'],
                'whatsapp_message' => ['label' => 'Default WhatsApp booking message', 'type' => 'text', 'rules' => 'required|string|max:500', 'default' => 'Hello GetRider, I would like to book a rider for a delivery. Please share the booking process.'],
                'inquiry_notify_enabled' => ['label' => 'Email me when a new contact inquiry arrives', 'type' => 'boolean', 'rules' => 'boolean', 'default' => '0'],
                'inquiry_notify_email' => ['label' => 'Notification email address', 'type' => 'email', 'rules' => 'nullable|required_if:inquiry_notify_enabled,1|email:rfc|max:120', 'default' => null],
                'contact_success_message' => ['label' => 'Message shown after the contact form is sent', 'type' => 'string', 'rules' => 'required|string|max:250', 'default' => 'Thank you! Your message has been received. Our team will contact you soon.'],
                'maintenance_mode' => ['label' => 'Maintenance mode (hides the public website; the admin stays available)', 'type' => 'boolean', 'rules' => 'boolean', 'default' => '0'],
                'maintenance_message' => ['label' => 'Maintenance message', 'type' => 'text', 'rules' => 'nullable|string|max:300', 'default' => 'We are updating our website. For bookings, please call or WhatsApp us.'],
            ],
        ],
    ],
];
