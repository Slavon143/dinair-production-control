<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\PleatSetting;
use App\Models\ProductionSetting;
use App\Models\RollWidth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('settings.index', [
            'materials' => Material::orderBy('name')->get(),
            'rollWidths' => RollWidth::orderBy('width_mm')->get(),
            'pleatSettings' => PleatSetting::orderBy('height_mm')->get(),
            'edgeMarginLeftMm' => $this->setting('edge_margin_left_mm', 15),
            'edgeMarginRightMm' => $this->setting('edge_margin_right_mm', 15),
        ]);
    }

    public function storeMaterial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:materials,name'],
        ]);

        Material::create($data);

        return back()->with('status', 'Material added.');
    }

    public function deleteMaterial(Material $material): RedirectResponse
    {
        $material->delete();

        return back()->with('status', 'Material deleted.');
    }

    public function storeRollWidth(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'width_mm' => ['required', 'integer', 'min:1', 'unique:roll_widths,width_mm'],
        ]);

        RollWidth::create($data);

        return back()->with('status', 'Roll width added.');
    }

    public function deleteRollWidth(RollWidth $rollWidth): RedirectResponse
    {
        $rollWidth->delete();

        return back()->with('status', 'Roll width deleted.');
    }

    public function storePleatSetting(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'height_mm' => ['required', 'integer', 'min:1', 'unique:pleat_settings,height_mm'],
            'step_mm' => ['required', 'numeric', 'min:0.01'],
        ]);

        PleatSetting::create($data);

        return back()->with('status', 'Pleat setting added.');
    }

    public function deletePleatSetting(PleatSetting $pleatSetting): RedirectResponse
    {
        $pleatSetting->delete();

        return back()->with('status', 'Pleat setting deleted.');
    }

    public function updateMargin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'edge_margin_left_mm' => ['required', 'numeric', 'min:0'],
            'edge_margin_right_mm' => ['required', 'numeric', 'min:0'],
        ]);

        foreach ($data as $key => $value) {
            ProductionSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('status', 'Edge margins updated.');
    }

    private function setting(string $key, float $default): float
    {
        $value = ProductionSetting::query()
            ->where('key', $key)
            ->value('value');

        return $value === null ? $default : (float) $value;
    }
}
