<?php

use App\Models\PleatSetting;
use App\Services\PleatCalculator;

beforeEach(function () {
    PleatSetting::create([
        'height_mm' => 45,
        'step_mm' => 5.3,
    ]);
});

it('calculates whole pleats, cutting capacity, material and waste precisely', function () {
    $result = app(PleatCalculator::class)->calculate(
        quantity: 10,
        heightMm: 45,
        filterWidthMm: 200,
        filterLengthMm: 500,
        rollWidthMm: 606,
        edgeMarginLeftMm: 15,
        edgeMarginRightMm: 15,
    );

    expect($result)
        ->pleats_per_filter->toBe(95)
        ->filters_per_cut->toBe(2)
        ->cuts->toBe(5)
        ->empty_slots->toBe(0)
        ->usable_width_mm->toEqual(576.0)
        ->actual_filter_length_mm->toEqual(503.5);

    $expectedMaterialPerFilterMm = 95 * 2 * hypot(45, 5.3 / 2);

    $this->assertEqualsWithDelta(
        $expectedMaterialPerFilterMm / 1000,
        $result['material_length_per_filter_m'],
        0.000001
    );

    $wasteBreakdown = $result['margin_waste_m2']
        + $result['glue_gap_waste_m2']
        + $result['free_usable_waste_m2']
        + $result['empty_slot_waste_m2'];

    $this->assertEqualsWithDelta($result['waste_m2'], $wasteBreakdown, 0.000001);
});

it('uses only left and right margins when calculating cutting capacity', function () {
    $result = app(PleatCalculator::class)->calculate(
        quantity: 4,
        heightMm: 45,
        filterWidthMm: 190,
        filterLengthMm: 500,
        rollWidthMm: 606,
        edgeMarginLeftMm: 15,
        edgeMarginRightMm: 15,
    );

    expect($result['usable_width_mm'])->toEqual(576.0)
        ->and($result['filters_per_cut'])->toBe(3)
        ->and($result['cuts'])->toBe(2)
        ->and($result['empty_slots'])->toBe(2)
        ->and($result['glue_gap_mm'])->toBe(0)
        ->and($result['glue_gap_waste_m2'])->toBe(0);
});
