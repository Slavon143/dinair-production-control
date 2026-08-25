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
        'machine_starts',
        'startup_rejects',
        'height_mm',
        'filter_width_mm',
        'filter_length_mm',
        'pleat_step_mm',
        'pleats_per_filter',
        'material_length_per_filter_m',
        'edge_margin_left_mm',
        'edge_margin_right_mm',
        'glue_gap_mm',
        'usable_width_mm',
        'filters_per_cut',
        'cuts',
        'total_slots',
        'empty_slots',
        'total_roll_length_m',
        'used_material_m2',
        'useful_material_m2',
        'waste_m2',
        'waste_percent',
        'edge_waste_m2',
        'glue_gap_waste_m2',
        'free_width_waste_m2',
        'empty_slot_waste_m2',
        'startup_reject_waste_m2',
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
