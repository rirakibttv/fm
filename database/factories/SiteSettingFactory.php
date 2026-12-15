<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SiteSetting> */
class SiteSettingFactory extends Factory
{
    protected $model = SiteSetting::class;

    public function definition(): array
    {
        return [
            'id' => 1,
            'site_name' => 'F.M Auto Rice Mill',
            'slogan' => 'Three Mango Brand',
            'short_description' => 'Rice milling and processing.',
            'phone' => null,
            'email' => null,
            'address' => 'Rajshahi, Bangladesh',
            'logo_path' => null,
            'facebook_url' => null,
            'youtube_url' => null,
            'instagram_url' => null,
            'linkedin_url' => null,
        ];
    }
}
