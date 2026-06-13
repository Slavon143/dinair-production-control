<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\PleatSetting;
use App\Models\ProductionSetting;
use App\Models\RollWidth;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('settings.index', [
            'materials' => Material::orderBy('name')->get(),
            'rollWidths' => RollWidth::orderBy('width_mm')->get(),
            'pleatSettings' => PleatSetting::orderBy('height_mm')->get(),
            'totalMarginMm' => ProductionSetting::query()
                    ->where('key', 'total_margin_mm')
                    ->value('value') ?? 30,
        ]);
    }

    public function storeMaterial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:materials,name'],
        ]);

        Material::create($data);

        return back();
    }

    public function deleteMaterial(Material $material): RedirectResponse
    {
        $material->delete();

        return back();
    }

    public function storeRollWidth(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'width_mm' => ['required', 'integer', 'min:1', 'unique:roll_widths,width_mm'],
        ]);

        RollWidth::create($data);

        return back();
    }

    public function deleteRollWidth(RollWidth $rollWidth): RedirectResponse
    {
        $rollWidth->delete();

        return back();
    }

    public function storePleatSetting(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'height_mm' => ['required', 'integer', 'min:1', 'unique:pleat_settings,height_mm'],
            'step_mm' => ['required', 'numeric', 'min:0.01'],
        ]);

        PleatSetting::create($data);

        return back();
    }

    public function deletePleatSetting(PleatSetting $pleatSetting): RedirectResponse
    {
        $pleatSetting->delete();

        return back();
    }

    public function updateMargin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'total_margin_mm' => ['required', 'numeric', 'min:0'],
        ]);

        ProductionSetting::updateOrCreate(
            ['key' => 'total_margin_mm'],
            ['value' => $data['total_margin_mm']]
        );

        return back();
    }
}
