<?php

namespace App\Services;

use App\Models\PleatSetting;
use App\Models\ProductionSetting;
use InvalidArgumentException;

class PleatCalculator
{
    public function calculate(
        int $quantity,
        float $heightMm,
        float $filterWidthMm,
        float $filterLengthMm,
        float $rollWidthMm,
        ?float $totalMarginMm = null
    ): array {
        $setting = PleatSetting::query()
            ->where('height_mm', (int) $heightMm)
            ->first();

        if (! $setting) {
            throw new InvalidArgumentException('Для этой высоты не задан шаг складки.');
        }

        $pleatStepMm = (float) $setting->step_mm;

        $totalMarginMm ??= (float) ProductionSetting::query()
            ->where('key', 'total_margin_mm')
            ->value('value');

        if ($totalMarginMm < 0) {
            throw new InvalidArgumentException('Запас не может быть отрицательным.');
        }

        $usableWidthMm = $rollWidthMm - $totalMarginMm;

        if ($usableWidthMm <= 0) {
            throw new InvalidArgumentException('Рабочая ширина рулона меньше или равна нулю.');
        }

        if ($filterWidthMm > $usableWidthMm) {
            throw new InvalidArgumentException('Ширина фильтра больше рабочей ширины рулона.');
        }

        $filtersPerCut = (int) floor($usableWidthMm / $filterWidthMm);

        if ($filtersPerCut < 1) {
            throw new InvalidArgumentException('Фильтр не помещается в рулон.');
        }

        $cuts = (int) ceil($quantity / $filtersPerCut);

        $totalSlots = $cuts * $filtersPerCut;
        $emptySlots = $totalSlots - $quantity;

        $pleatsPerFilter = $filterLengthMm / $pleatStepMm;

        $materialLengthPerFilterMm = $pleatsPerFilter * 2 * $heightMm;

        $totalRollLengthMm = $cuts * $materialLengthPerFilterMm;

        $usedMaterialMm2 = $rollWidthMm * $totalRollLengthMm;

        $usefulMaterialMm2 = $quantity * $filterWidthMm * $materialLengthPerFilterMm;

        $wasteMm2 = $usedMaterialMm2 - $usefulMaterialMm2;

        $marginWasteMm2 = $totalMarginMm * $totalRollLengthMm;

        $freeUsableWidthPerCut = $usableWidthMm - ($filtersPerCut * $filterWidthMm);

        $freeUsableWasteMm2 = $freeUsableWidthPerCut * $totalRollLengthMm;

        $emptySlotWasteMm2 = $emptySlots * $filterWidthMm * $materialLengthPerFilterMm;

        return [
            'total_margin_mm' => $totalMarginMm,
            'usable_width_mm' => $usableWidthMm,

            'pleat_step_mm' => $pleatStepMm,
            'pleats_per_filter' => $pleatsPerFilter,
            'material_length_per_filter_m' => $materialLengthPerFilterMm / 1000,

            'filters_per_cut' => $filtersPerCut,
            'cuts' => $cuts,
            'total_slots' => $totalSlots,
            'empty_slots' => $emptySlots,

            'total_roll_length_m' => $totalRollLengthMm / 1000,
            'used_material_m2' => $usedMaterialMm2 / 1_000_000,
            'useful_material_m2' => $usefulMaterialMm2 / 1_000_000,

            'margin_waste_m2' => $marginWasteMm2 / 1_000_000,
            'free_usable_waste_m2' => $freeUsableWasteMm2 / 1_000_000,
            'empty_slot_waste_m2' => $emptySlotWasteMm2 / 1_000_000,

            'waste_m2' => $wasteMm2 / 1_000_000,
            'waste_percent' => ($wasteMm2 / $usedMaterialMm2) * 100,
            'load_percent' => ($usefulMaterialMm2 / $usedMaterialMm2) * 100,
        ];
    }
}
