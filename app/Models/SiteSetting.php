<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'id',
    'site_name',
    'slogan',
    'short_description',
    'phone',
    'email',
    'address',
    'logo_path',
    'facebook_url',
    'youtube_url',
    'instagram_url',
    'linkedin_url',
])]
class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    protected $primaryKey = 'id';
}
