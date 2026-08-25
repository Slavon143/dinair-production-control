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
        ?float $edgeMarginLeftMm = null,
        ?float $edgeMarginRightMm = null,
        int $machineStarts = 0,
    ): array {
        if ($quantity < 1 || $heightMm <= 0 || $filterWidthMm <= 0 || $filterLengthMm <= 0 || $rollWidthMm <= 0) {
            throw new InvalidArgumentException('Все размеры и количество должны быть больше нуля.');
        }

        $setting = PleatSetting::query()
            ->where('height_mm', (int) $heightMm)
            ->first();

        if (! $setting) {
            throw new InvalidArgumentException('Для этой высоты не задан шаг складки.');
        }

        $pleatStepMm = (float) $setting->step_mm;

        $edgeMarginLeftMm ??= $this->setting('edge_margin_left_mm', 15);
        $edgeMarginRightMm ??= $this->setting('edge_margin_right_mm', 15);

        if ($edgeMarginLeftMm < 0 || $edgeMarginRightMm < 0) {
            throw new InvalidArgumentException('Боковые отступы не могут быть отрицательными.');
        }

        if ($machineStarts < 0) {
            throw new InvalidArgumentException('Количество запусков машины не может быть отрицательным.');
        }

        $totalMarginMm = $edgeMarginLeftMm + $edgeMarginRightMm;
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

        // Each machine start or restart produces one rejected filter.
        // Quantity always represents accepted filters only.
        $startupRejects = $machineStarts;
        $requiredSlots = $quantity + $startupRejects;
        $cuts = (int) ceil($requiredSlots / $filtersPerCut);

        $totalSlots = $cuts * $filtersPerCut;
        $emptySlots = $totalSlots - $requiredSlots;

        // Производить дробную складку невозможно, поэтому количество округляется вверх.
        $pleatsPerFilter = (int) ceil($filterLengthMm / $pleatStepMm);
        $actualFilterLengthMm = $pleatsPerFilter * $pleatStepMm;

        // Развёрнутая длина одной V-образной складки: две наклонные стороны.
        $materialPerPleatMm = 2 * hypot($heightMm, $pleatStepMm / 2);
        $materialLengthPerFilterMm = $pleatsPerFilter * $materialPerPleatMm;

        $totalRollLengthMm = $cuts * $materialLengthPerFilterMm;

        $usedMaterialMm2 = $rollWidthMm * $totalRollLengthMm;

        $usefulMaterialMm2 = $quantity * $filterWidthMm * $materialLengthPerFilterMm;

        $wasteMm2 = $usedMaterialMm2 - $usefulMaterialMm2;

        $marginWasteMm2 = $totalMarginMm * $totalRollLengthMm;

        $occupiedWidthPerCutMm = $filtersPerCut * $filterWidthMm;
        $freeUsableWidthPerCut = max(0, $usableWidthMm - $occupiedWidthPerCutMm);

        $freeUsableWasteMm2 = $freeUsableWidthPerCut * $totalRollLengthMm;

        $emptySlotWasteMm2 = $emptySlots * $filterWidthMm * $materialLengthPerFilterMm;
        $startupRejectWasteMm2 = $startupRejects * $filterWidthMm * $materialLengthPerFilterMm;

        return [
            'edge_margin_left_mm' => $edgeMarginLeftMm,
            'edge_margin_right_mm' => $edgeMarginRightMm,
            'total_margin_mm' => $totalMarginMm,
            'glue_gap_mm' => 0,
            'usable_width_mm' => $usableWidthMm,
            'occupied_width_per_cut_mm' => $occupiedWidthPerCutMm,
            'free_width_per_cut_mm' => $freeUsableWidthPerCut,

            'pleat_step_mm' => $pleatStepMm,
            'pleats_per_filter' => $pleatsPerFilter,
            'actual_filter_length_mm' => $actualFilterLengthMm,
            'material_length_per_filter_m' => $materialLengthPerFilterMm / 1000,

            'filters_per_cut' => $filtersPerCut,
            'machine_starts' => $machineStarts,
            'startup_rejects' => $startupRejects,
            'cuts' => $cuts,
            'total_slots' => $totalSlots,
            'empty_slots' => $emptySlots,

            'total_roll_length_m' => $totalRollLengthMm / 1000,
            'used_material_m2' => $usedMaterialMm2 / 1_000_000,
            'useful_material_m2' => $usefulMaterialMm2 / 1_000_000,

            'margin_waste_m2' => $marginWasteMm2 / 1_000_000,
            'glue_gap_waste_m2' => 0,
            'free_usable_waste_m2' => $freeUsableWasteMm2 / 1_000_000,
            'empty_slot_waste_m2' => $emptySlotWasteMm2 / 1_000_000,
            'startup_reject_waste_m2' => $startupRejectWasteMm2 / 1_000_000,

            'waste_m2' => $wasteMm2 / 1_000_000,
            'waste_percent' => ($wasteMm2 / $usedMaterialMm2) * 100,
            'load_percent' => ($usefulMaterialMm2 / $usedMaterialMm2) * 100,
        ];
    }

    private function setting(string $key, float $default): float
    {
        $value = ProductionSetting::query()
            ->where('key', $key)
            ->value('value');

        return $value === null ? $default : (float) $value;
    }
}
