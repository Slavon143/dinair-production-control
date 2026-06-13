<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PleatSetting extends Model
{
    protected $fillable = [
        'height_mm',
        'step_mm',
    ];
}
