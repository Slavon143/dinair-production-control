<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\PleatProduction;
use App\Models\PleatSetting;
use App\Models\RollWidth;
use App\Services\PleatCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PleatProductionController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input('date', now()->toDateString());

        $query = PleatProduction::query()
            ->with(['material', 'rollWidth', 'user'])
            ->whereDate('production_date', $date);

        if ($request->filled('material_id')) {
            $query->where('material_id', $request->material_id);
        }

        if ($request->filled('roll_width_id')) {
            $query->where('roll_width_id', $request->roll_width_id);
        }

        if ($request->filled('height_mm')) {
            $query->where('height_mm', $request->height_mm);
        }

        $items = $query->latest()->get();

        return view('pleat.index', [
            'date' => $date,
            'items' => $items,
            'materials' => Material::orderBy('name')->get(),
            'rollWidths' => RollWidth::orderBy('width_mm')->get(),
            'pleatSettings' => PleatSetting::orderBy('height_mm')->get(),

            'filters' => [
                'material_id' => $request->input('material_id'),
                'roll_width_id' => $request->input('roll_width_id'),
                'height_mm' => $request->input('height_mm'),
            ],

            'summary' => [
                'quantity' => $items->sum('quantity'),
                'total_roll_length_m' => $items->sum('total_roll_length_m'),
                'used_material_m2' => $items->sum('used_material_m2'),
                'useful_material_m2' => $items->sum('useful_material_m2'),
                'waste_m2' => $items->sum('waste_m2'),

                'useful_roll_length_m' => $items->sum(function ($item) {
                    $rollWidthM = $item->rollWidth->width_mm / 1000;

                    return $rollWidthM > 0
                        ? $item->useful_material_m2 / $rollWidthM
                        : 0;
                }),

                'waste_roll_length_m' => $items->sum(function ($item) {
                    $rollWidthM = $item->rollWidth->width_mm / 1000;

                    return $rollWidthM > 0
                        ? $item->waste_m2 / $rollWidthM
                        : 0;
                }),
            ],
        ]);
    }

    public function store(Request $request, PleatCalculator $calculator): RedirectResponse
    {
        $data = $request->validate([
            'production_date' => ['required', 'date'],
            'material_id' => ['required', 'exists:materials,id'],
            'roll_width_id' => ['required', 'exists:roll_widths,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'height_mm' => ['required', 'numeric', 'min:1', 'exists:pleat_settings,height_mm'],
            'filter_width_mm' => ['required', 'numeric', 'min:1'],
            'filter_length_mm' => ['required', 'numeric', 'min:1'],
        ]);

        $rollWidth = RollWidth::findOrFail($data['roll_width_id']);

        try {
            $calculated = $calculator->calculate(
                quantity: (int) $data['quantity'],
                heightMm: (float) $data['height_mm'],
                filterWidthMm: (float) $data['filter_width_mm'],
                filterLengthMm: (float) $data['filter_length_mm'],
                rollWidthMm: (float) $rollWidth->width_mm,
            );
        } catch (\InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['calculation' => $e->getMessage()]);
        }

        PleatProduction::create([
            ...$data,
            'user_id' => auth()->id(),
            'pleat_step_mm' => $calculated['pleat_step_mm'],
            'filters_per_cut' => $calculated['filters_per_cut'],
            'cuts' => $calculated['cuts'],
            'total_slots' => $calculated['total_slots'],
            'empty_slots' => $calculated['empty_slots'],
            'total_roll_length_m' => $calculated['total_roll_length_m'],
            'used_material_m2' => $calculated['used_material_m2'],
            'useful_material_m2' => $calculated['useful_material_m2'],
            'waste_m2' => $calculated['waste_m2'],
            'waste_percent' => $calculated['waste_percent'],
        ]);

        return redirect()->route('pleat.index', ['date' => $data['production_date']]);
    }

    public function destroy(PleatProduction $pleatProduction): RedirectResponse
    {
        $date = $pleatProduction->production_date;

        $pleatProduction->delete();

        return redirect()->route('pleat.index', ['date' => $date]);
    }
}
