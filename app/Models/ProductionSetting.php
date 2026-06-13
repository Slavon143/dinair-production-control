<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];
}
