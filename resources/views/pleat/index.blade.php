<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-950">Production</h1>
                <p class="mt-1 text-sm text-slate-500">Calculate material consumption and maintain daily production records.</p>
            </div>
            <a href="#new-production"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                New entry
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if ($errors->any())
            <section class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <div class="font-semibold text-red-900">Unable to save the production entry</div>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('pleat.index') }}" class="grid gap-3 md:grid-cols-2 xl:grid-cols-[260px_1fr_1fr_1fr_auto] xl:items-end">
                <div x-data="{ allTime: {{ $allTime ? 'true' : 'false' }} }">
                    <label for="filter-date" class="block text-xs font-medium text-slate-600">Production date</label>
                    <div class="mt-1.5 flex items-center gap-3">
                        <input id="filter-date" type="date" name="date" value="{{ $date }}" :disabled="allTime"
                               :class="allTime ? 'bg-slate-100 text-slate-400' : 'bg-white text-slate-900'"
                               class="min-w-0 flex-1 rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <label class="flex shrink-0 items-center gap-2 text-sm font-medium text-slate-700">
                            <input type="checkbox" name="all_time" value="1" x-model="allTime" @checked($allTime)
                                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            All time
                        </label>
                    </div>
                </div>

                <div>
                    <label for="filter-material" class="block text-xs font-medium text-slate-600">Material</label>
                    <select id="filter-material" name="material_id" class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">All materials</option>
                        @foreach ($materials as $material)
                            <option value="{{ $material->id }}" @selected(($filters['material_id'] ?? null) == $material->id)>{{ $material->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-roll" class="block text-xs font-medium text-slate-600">Roll width</label>
                    <select id="filter-roll" name="roll_width_id" class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">All roll widths</option>
                        @foreach ($rollWidths as $rollWidth)
                            <option value="{{ $rollWidth->id }}" @selected(($filters['roll_width_id'] ?? null) == $rollWidth->id)>{{ $rollWidth->width_mm }} mm</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-height" class="block text-xs font-medium text-slate-600">Pleat height</label>
                    <select id="filter-height" name="height_mm" class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">All heights</option>
                        @foreach ($pleatSettings as $setting)
                            <option value="{{ $setting->height_mm }}" @selected(($filters['height_mm'] ?? null) == $setting->height_mm)>{{ $setting->height_mm }} mm</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button class="flex-1 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Apply</button>
                    <a href="{{ route('pleat.index', $allTime ? ['all_time' => 1] : ['date' => $date]) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
                </div>
            </form>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @php
                $summaryCards = [
                    ['label' => 'Filters produced', 'value' => number_format($summary['quantity'], 0, '.', ' '), 'note' => $items->count().' production records'],
                    ['label' => 'Roll consumed', 'value' => number_format($summary['total_roll_length_m'], 3, '.', ' ').' m', 'note' => number_format($summary['pleats'], 0, '.', ' ').' total pleats'],
                    ['label' => 'Material used', 'value' => number_format($summary['used_material_m2'], 3, '.', ' ').' m²', 'note' => number_format($summary['useful_material_m2'], 3, '.', ' ').' m² in filters'],
                    ['label' => 'Material waste', 'value' => number_format($summary['waste_m2'], 3, '.', ' ').' m²', 'note' => number_format($summary['waste_roll_length_m'], 3, '.', ' ').' equivalent meters'],
                ];
            @endphp

            @foreach ($summaryCards as $card)
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="text-sm font-medium text-slate-500">{{ $card['label'] }}</div>
                    <div class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">{{ $card['value'] }}</div>
                    <div class="mt-1 text-xs text-slate-500">{{ $card['note'] }}</div>
                </article>
            @endforeach
        </section>

        <div class="grid items-start gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
            <section id="new-production" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm xl:sticky xl:top-6">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="font-semibold text-slate-950">New production entry</h2>
                    <p class="mt-1 text-sm text-slate-500">Production date: {{ $entryDate }}</p>
                </div>

                <form method="POST" action="{{ route('pleat.store') }}" class="space-y-4 p-5">
                    @csrf
                    <input type="hidden" name="production_date" value="{{ $entryDate }}">

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="material_id" class="block text-sm font-medium text-slate-700">Material</label>
                            <select id="material_id" name="material_id" required class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}" @selected(old('material_id') == $material->id)>{{ $material->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="roll_width_id" class="block text-sm font-medium text-slate-700">Roll width</label>
                            <select id="roll_width_id" name="roll_width_id" required class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach ($rollWidths as $rollWidth)
                                    <option value="{{ $rollWidth->id }}" @selected(old('roll_width_id') == $rollWidth->id)>{{ $rollWidth->width_mm }} mm</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-slate-700">Quantity</label>
                            <input id="quantity" type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required
                                   class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="height_mm" class="block text-sm font-medium text-slate-700">Pleat height</label>
                            <select id="height_mm" name="height_mm" required class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach ($pleatSettings as $setting)
                                    <option value="{{ $setting->height_mm }}" @selected(old('height_mm') == $setting->height_mm)>{{ $setting->height_mm }} mm · step {{ $setting->step_mm }} mm</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="filter_width_mm" class="block text-sm font-medium text-slate-700">Filter width, mm</label>
                            <input id="filter_width_mm" type="number" name="filter_width_mm" min="1" step="0.1" value="{{ old('filter_width_mm', 200) }}" required
                                   class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="filter_length_mm" class="block text-sm font-medium text-slate-700">Filter length, mm</label>
                            <input id="filter_length_mm" type="number" name="filter_length_mm" min="1" step="0.1" value="{{ old('filter_length_mm', 500) }}" required
                                   class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="rounded-lg bg-slate-50 p-3 text-xs leading-5 text-slate-600">
                        <div class="font-medium text-slate-700">Cutting allowances</div>
                        <div class="mt-1">Left: {{ number_format($calculationSettings['edge_margin_left_mm'], 1, '.', ' ') }} mm · Right: {{ number_format($calculationSettings['edge_margin_right_mm'], 1, '.', ' ') }} mm</div>
                        <a href="{{ route('settings.index') }}" class="mt-1 inline-flex font-medium text-blue-600 hover:text-blue-700">Change settings</a>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Calculate and save</button>
                </form>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-950">Production records</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $allTime ? 'All time' : $date }} · {{ $items->count() }} records</p>
                    </div>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse ($items as $item)
                        @php
                            $rollWidthM = $item->rollWidth->width_mm / 1000;
                            $usefulRollLengthM = $rollWidthM > 0 ? $item->useful_material_m2 / $rollWidthM : 0;
                            $wasteRollLengthM = $rollWidthM > 0 ? $item->waste_m2 / $rollWidthM : 0;
                        @endphp

                        <details class="group">
                            <summary class="cursor-pointer list-none px-5 py-4 transition hover:bg-slate-50">
                                <div class="grid grid-cols-2 items-center gap-x-4 gap-y-3 md:grid-cols-4 2xl:grid-cols-[1.1fr_1.4fr_.8fr_.9fr_.9fr_auto]">
                                    <div>
                                        <div class="text-xs text-slate-500">Material</div>
                                        <div class="mt-0.5 font-semibold text-slate-950">{{ $item->material->name }} · {{ $item->rollWidth->width_mm }} mm</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500">Filter specification</div>
                                        <div class="mt-0.5 font-medium text-slate-900">{{ number_format($item->height_mm, 0) }} × {{ number_format($item->filter_width_mm, 0) }} × {{ number_format($item->filter_length_mm, 0) }} mm</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500">Quantity</div>
                                        <div class="mt-0.5 font-semibold text-slate-950">{{ number_format($item->quantity, 0, '.', ' ') }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500">Roll length</div>
                                        <div class="mt-0.5 font-semibold text-slate-950">{{ number_format($item->total_roll_length_m, 3, '.', ' ') }} m</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500">Waste</div>
                                        <div class="mt-0.5 font-semibold {{ $item->waste_percent > 20 ? 'text-amber-700' : 'text-slate-950' }}">{{ number_format($item->waste_m2, 3, '.', ' ') }} m² · {{ number_format($item->waste_percent, 1, '.', ' ') }}%</div>
                                    </div>
                                    <svg class="hidden h-5 w-5 text-slate-400 transition group-open:rotate-180 2xl:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </summary>

                            <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-5">
                                <div class="grid gap-5 lg:grid-cols-2">
                                    <div>
                                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pleat and cutting plan</h3>
                                        <dl class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                            <div><dt class="text-xs text-slate-500">Pleat step</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($item->pleat_step_mm, 2) }} mm</dd></div>
                                            <div><dt class="text-xs text-slate-500">Pleats / filter</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->pleats_per_filter ?: '—' }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Material / filter</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->material_length_per_filter_m > 0 ? number_format($item->material_length_per_filter_m, 3, '.', ' ').' m' : '—' }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Filters / cut</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->filters_per_cut }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Cuts</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->cuts }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Empty positions</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->empty_slots }}</dd></div>
                                        </dl>
                                    </div>

                                    <div>
                                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Material result</h3>
                                        <dl class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                            <div><dt class="text-xs text-slate-500">Material used</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($item->used_material_m2, 3, '.', ' ') }} m²</dd></div>
                                            <div><dt class="text-xs text-slate-500">Material in filters</dt><dd class="mt-0.5 text-sm font-medium text-emerald-700">{{ number_format($item->useful_material_m2, 3, '.', ' ') }} m²</dd></div>
                                            <div><dt class="text-xs text-slate-500">Waste</dt><dd class="mt-0.5 text-sm font-medium text-amber-700">{{ number_format($item->waste_m2, 3, '.', ' ') }} m²</dd></div>
                                            <div><dt class="text-xs text-slate-500">Useful roll equivalent</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($usefulRollLengthM, 3, '.', ' ') }} m</dd></div>
                                            <div><dt class="text-xs text-slate-500">Waste roll equivalent</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($wasteRollLengthM, 3, '.', ' ') }} m</dd></div>
                                            <div><dt class="text-xs text-slate-500">Efficiency</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format(100 - $item->waste_percent, 1, '.', ' ') }}%</dd></div>
                                        </dl>
                                    </div>
                                </div>

                                @if ($item->pleats_per_filter > 0)
                                    <div class="mt-5 border-t border-slate-200 pt-4">
                                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Waste breakdown</h3>
                                        <dl class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                            <div><dt class="text-xs text-slate-500">Roll edges</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($item->edge_waste_m2, 3, '.', ' ') }} m²</dd></div>
                                            @if ($item->glue_gap_waste_m2 > 0)
                                                <div><dt class="text-xs text-slate-500">Historical gluing gaps</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($item->glue_gap_waste_m2, 3, '.', ' ') }} m²</dd></div>
                                            @endif
                                            <div><dt class="text-xs text-slate-500">Unused width</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($item->free_width_waste_m2, 3, '.', ' ') }} m²</dd></div>
                                            <div><dt class="text-xs text-slate-500">Empty positions</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($item->empty_slot_waste_m2, 3, '.', ' ') }} m²</dd></div>
                                        </dl>
                                    </div>
                                @endif

                                <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4">
                                    <div class="text-xs text-slate-500">Created by {{ $item->user->name }} · {{ $item->created_at->format('Y-m-d H:i') }}</div>
                                    <form method="POST" action="{{ route('pleat.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm font-medium text-red-600 hover:text-red-700" onclick="return confirm('Delete this production record?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </details>
                    @empty
                        <div class="px-5 py-14 text-center">
                            <div class="font-medium text-slate-900">No production records</div>
                            <p class="mt-1 text-sm text-slate-500">Add the first entry for this production date.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
