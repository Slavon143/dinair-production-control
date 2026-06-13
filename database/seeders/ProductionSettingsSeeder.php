<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\PleatSetting;
use App\Models\RollWidth;
use Illuminate\Database\Seeder;

class ProductionSettingsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['F7', 'F5'] as $name) {
            Material::updateOrCreate(['name' => $name]);
        }

        foreach ([606, 1200] as $width) {
            RollWidth::updateOrCreate(['width_mm' => $width]);
        }

        PleatSetting::updateOrCreate(
            ['height_mm' => 45],
            ['step_mm' => 5.3]
        );

        PleatSetting::updateOrCreate(
            ['height_mm' => 22],
            ['step_mm' => 3.5]
        );
    }
}
