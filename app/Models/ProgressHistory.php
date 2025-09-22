<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressHistory extends Model
{
    protected $fillable = ['total_progress'];

    protected $table = 'progress_history';

    public $timestamps = false; // Nonaktifkan created_at/updated_at

    // Tentukan kolom untuk sorting
    protected $dates = ['recorded_at'];
}
