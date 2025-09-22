<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = ['name', 'position', 'description', 'photo', 'active'];

    protected $table = 'team_members';
}
