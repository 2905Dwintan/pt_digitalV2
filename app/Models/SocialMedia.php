<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    protected $fillable = ['name_account', 'link', 'platform', 'photo', 'active'];

    protected $table = 'social_media';
}
