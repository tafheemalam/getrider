<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('getrider.settings') as $group => $definition) {
            foreach ($definition['fields'] as $key => $field) {
                SiteSetting::firstOrCreate(['key' => $key], [
                    'group' => $group,
                    'type' => $field['type'],
                    'value' => $field['default'] ?? null,
                ]);
            }
        }
    }
}
