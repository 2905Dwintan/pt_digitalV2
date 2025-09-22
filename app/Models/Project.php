<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'client', 'start_date', 'end_date', 'progress', 'description'];

    protected $table = 'projects';

    // Tambahkan ini: casting tanggal ke Carbon
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}
