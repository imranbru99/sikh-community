<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SangatNight extends Model
{
    protected $table = 'sangat_nights';

    protected $fillable = ['gathering_name', 'gurdwara_name', 'meets_on', 'theme_name', 'attended', 'youth', 'note'];

    protected $casts = ['meets_on' => 'date', 'youth' => 'boolean'];
}
