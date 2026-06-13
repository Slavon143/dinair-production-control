<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PleatProduction extends Model
{
    protected $fillable = [
        'user_id',
        'material_id',
        'roll_width_id',
        'production_date',
        'quantity',
        'height_mm',
        'filter_width_mm',
        'filter_length_mm',
        'pleat_step_mm',
        'filters_per_cut',
        'cuts',
        'total_slots',
        'empty_slots',
        'total_roll_length_m',
        'used_material_m2',
        'useful_material_m2',
        'waste_m2',
        'waste_percent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function rollWidth()
    {
        return $this->belongsTo(RollWidth::class);
    }
}
