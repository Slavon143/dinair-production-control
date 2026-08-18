<?php

use App\Http\Controllers\PleatProductionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Models\Material;
use App\Models\PleatProduction;
use App\Models\PleatSetting;
use App\Models\RollWidth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function (Request $request) {
    $today = now()->toDateString();
    $productions = PleatProduction::query()
        ->whereDate('production_date', $today);

    $usedMaterialM2 = (float) (clone $productions)->sum('used_material_m2');
    $usefulMaterialM2 = (float) (clone $productions)->sum('useful_material_m2');

    $trendRangeOptions = [
        '14d' => '14 days',
        '30d' => '30 days',
        '3m' => '3 months',
        '6m' => '6 months',
        '12m' => '12 months',
    ];
    $trendRange = (string) $request->input('trend_range', '6m');

    if (! array_key_exists($trendRange, $trendRangeOptions)) {
        $trendRange = '6m';
    }

    $trendEndDate = now()->startOfDay();
    [$trendStartDate, $trendInterval] = match ($trendRange) {
        '14d' => [$trendEndDate->copy()->subDays(13), 'day'],
        '30d' => [$trendEndDate->copy()->subDays(29), 'day'],
        '3m' => [$trendEndDate->copy()->subMonths(3), 'week'],
        '12m' => [$trendEndDate->copy()->subMonths(11)->startOfMonth(), 'month'],
        default => [$trendEndDate->copy()->subMonths(6), 'week'],
    };

    $trendRows = PleatProduction::query()
        ->selectRaw('production_date, SUM(used_material_m2) as used_material_m2, SUM(useful_material_m2) as useful_material_m2, SUM(waste_m2) as waste_m2')
        ->whereBetween('production_date', [$trendStartDate->toDateString(), $trendEndDate->toDateString()])
        ->groupBy('production_date')
        ->get();

    $trendBuckets = [];
    $trendBucketIndexes = [];
    $totalTrendDays = (int) $trendStartDate->diffInDays($trendEndDate);

    if ($trendInterval === 'day') {
        for ($day = 0; $day <= $totalTrendDays; $day++) {
            $date = $trendStartDate->copy()->addDays($day);
            $trendBucketIndexes[$date->toDateString()] = count($trendBuckets);
            $trendBuckets[] = [
                'title' => $date->toDateString(),
                'label' => $date->format('M j'),
                'used_material_m2' => 0,
                'useful_material_m2' => 0,
                'waste_m2' => 0,
            ];
        }
    } elseif ($trendInterval === 'week') {
        $weekCount = (int) ceil(($totalTrendDays + 1) / 7);

        for ($week = 0; $week < $weekCount; $week++) {
            $weekStart = $trendStartDate->copy()->addWeeks($week);
            $weekEnd = $weekStart->copy()->addDays(6)->min($trendEndDate);
            $trendBuckets[] = [
                'title' => $weekStart->toDateString().' — '.$weekEnd->toDateString(),
                'label' => $weekStart->format('M j'),
                'used_material_m2' => 0,
                'useful_material_m2' => 0,
                'waste_m2' => 0,
            ];
        }
    } else {
        $month = $trendStartDate->copy()->startOfMonth();

        while ($month->lessThanOrEqualTo($trendEndDate)) {
            $trendBucketIndexes[$month->format('Y-m')] = count($trendBuckets);
            $trendBuckets[] = [
                'title' => $month->format('F Y'),
                'label' => $month->format('M'),
                'used_material_m2' => 0,
                'useful_material_m2' => 0,
                'waste_m2' => 0,
            ];
            $month->addMonth();
        }
    }

    foreach ($trendRows as $row) {
        $rowDate = Carbon::parse($row->production_date)->startOfDay();
        $bucketIndex = match ($trendInterval) {
            'day' => $trendBucketIndexes[$rowDate->toDateString()] ?? null,
            'week' => intdiv((int) $trendStartDate->diffInDays($rowDate), 7),
            default => $trendBucketIndexes[$rowDate->format('Y-m')] ?? null,
        };

        if ($bucketIndex === null || ! isset($trendBuckets[$bucketIndex])) {
            continue;
        }

        $trendBuckets[$bucketIndex]['used_material_m2'] += (float) $row->used_material_m2;
        $trendBuckets[$bucketIndex]['useful_material_m2'] += (float) $row->useful_material_m2;
        $trendBuckets[$bucketIndex]['waste_m2'] += (float) $row->waste_m2;
    }

    $productionTrend = collect($trendBuckets);

    return view('dashboard', [
        'today' => $today,
        'metrics' => [
            'records' => (clone $productions)->count(),
            'quantity' => (int) (clone $productions)->sum('quantity'),
            'roll_length_m' => (float) (clone $productions)->sum('total_roll_length_m'),
            'waste_m2' => (float) (clone $productions)->sum('waste_m2'),
            'used_material_m2' => $usedMaterialM2,
            'useful_material_m2' => $usefulMaterialM2,
            'efficiency_percent' => $usedMaterialM2 > 0
                ? ($usefulMaterialM2 / $usedMaterialM2) * 100
                : 0,
        ],
        'referenceCounts' => [
            'materials' => Material::query()->count(),
            'roll_widths' => RollWidth::query()->count(),
            'pleat_settings' => PleatSetting::query()->count(),
        ],
        'productionTrend' => $productionTrend,
        'productionTrendMax' => max(1, (float) $productionTrend->max('used_material_m2')),
        'productionTrendStart' => $trendStartDate->toDateString(),
        'productionTrendEnd' => $trendEndDate->toDateString(),
        'trendRange' => $trendRange,
        'trendRangeOptions' => $trendRangeOptions,
        'recentProductions' => PleatProduction::query()
            ->with(['material', 'rollWidth', 'user'])
            ->latest('created_at')
            ->limit(6)
            ->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/pleat', [PleatProductionController::class, 'index'])
        ->name('pleat.index');

    Route::post('/pleat', [PleatProductionController::class, 'store'])
        ->name('pleat.store');

    Route::delete('/pleat/{pleatProduction}', [PleatProductionController::class, 'destroy'])
        ->name('pleat.destroy');

    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::post('/settings/materials', [SettingsController::class, 'storeMaterial'])
        ->name('settings.materials.store');

    Route::delete('/settings/materials/{material}', [SettingsController::class, 'deleteMaterial'])
        ->name('settings.materials.delete');

    Route::post('/settings/roll-widths', [SettingsController::class, 'storeRollWidth'])
        ->name('settings.roll-widths.store');

    Route::delete('/settings/roll-widths/{rollWidth}', [SettingsController::class, 'deleteRollWidth'])
        ->name('settings.roll-widths.delete');

    Route::post('/settings/pleat-settings', [SettingsController::class, 'storePleatSetting'])
        ->name('settings.pleat-settings.store');

    Route::delete('/settings/pleat-settings/{pleatSetting}', [SettingsController::class, 'deletePleatSetting'])
        ->name('settings.pleat-settings.delete');

    Route::post('/settings/margin', [SettingsController::class, 'updateMargin'])
        ->name('settings.margin.update');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
