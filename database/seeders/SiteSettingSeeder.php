<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->firstOrCreate(['id' => 1], [
            'site_name' => 'F.M Auto Rice Mill',
            'slogan' => 'Three Mango Brand',
            'short_description' => 'Rice milling and processing.',
            'address' => 'Rajshahi, Bangladesh',
        ]);
    }
}
