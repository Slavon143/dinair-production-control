<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-950 sm:text-2xl">Production</h1>
            <p class="mt-1 hidden text-sm text-slate-500 sm:block">Calculate material consumption and maintain daily production records.</p>
        </div>
    </x-slot>

    <div class="space-y-4 sm:space-y-6">
        @if ($errors->any())
            <section class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800 sm:p-4">
                <div class="font-semibold text-red-900">Unable to save the production entry</div>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section x-data="{ open: window.matchMedia('(min-width: 768px)').matches }"
                 class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex w-full items-center justify-between gap-3 px-4 py-3 md:hidden">
                <div>
                    <div class="text-sm font-semibold text-slate-950">Filters</div>
                    <div class="mt-0.5 text-xs text-slate-500">{{ $allTime ? 'All time' : $date }}</div>
                </div>
                <button type="button" @click="open = ! open" :aria-expanded="open" aria-label="Toggle filters" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                    <svg class="h-5 w-5 transition" :class="open && 'rotate-180'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
            </div>

            <form x-show="open" x-cloak method="GET" action="{{ route('pleat.index') }}" class="grid gap-3 border-t border-slate-200 p-3 md:grid-cols-2 md:border-t-0 md:p-4 xl:grid-cols-[260px_1fr_1fr_1fr_auto] xl:items-end">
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

        <section class="grid grid-cols-2 gap-2 sm:gap-4 xl:grid-cols-4">
            @php
                $summaryCards = [
                    ['label' => 'Filters produced', 'value' => number_format($summary['quantity'], 0, '.', ' '), 'note' => $items->count().' production records'],
                    ['label' => 'Roll consumed', 'value' => number_format($summary['total_roll_length_m'], 1, ',', ' ').' m', 'note' => number_format($summary['pleats'], 0, ',', ' ').' total pleats'],
                    ['label' => 'Material used', 'value' => number_format($summary['used_material_m2'], 1, ',', ' ').' m²', 'note' => number_format($summary['useful_material_m2'], 1, ',', ' ').' m² in filters'],
                    ['label' => 'Material waste', 'value' => number_format($summary['waste_m2'], 1, ',', ' ').' m²', 'note' => number_format($summary['waste_roll_length_m'], 1, ',', ' ').' equivalent meters'],
                ];
            @endphp

            @foreach ($summaryCards as $card)
                <article class="min-w-0 rounded-xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5">
                    <div class="truncate text-xs font-medium text-slate-500 sm:text-sm">{{ $card['label'] }}</div>
                    <div class="mt-1 whitespace-nowrap text-base font-semibold tracking-tight text-slate-950 sm:mt-2 sm:text-2xl">{{ $card['value'] }}</div>
                    <div class="mt-1 hidden text-xs text-slate-500 sm:block">{{ $card['note'] }}</div>
                </article>
            @endforeach
        </section>

        <div class="grid items-start gap-4 sm:gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
            <section id="new-production"
                     x-data="{ open: @js($errors->any()) || window.matchMedia('(min-width: 1280px)').matches }"
                     class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm xl:sticky xl:top-6">
                <div class="flex w-full items-center justify-between gap-3 px-4 py-3.5 sm:px-5 sm:py-4">
                    <div>
                        <h2 class="font-semibold text-slate-950">New production entry</h2>
                        <p class="mt-0.5 text-xs text-slate-500 sm:mt-1 sm:text-sm">Production date: {{ $entryDate }}</p>
                    </div>
                    <button type="button" @click="open = ! open" :aria-expanded="open" aria-label="Toggle production form" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                        <svg class="h-5 w-5 transition" :class="open && 'rotate-180'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                </div>

                <form x-show="open" x-cloak method="POST" action="{{ route('pleat.store') }}" class="space-y-4 border-t border-slate-200 p-4 sm:p-5">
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
                                    <option value="{{ $setting->height_mm }}" @selected(old('height_mm') == $setting->height_mm)>{{ number_format($setting->height_mm, 0, ',', ' ') }} mm · step {{ number_format($setting->step_mm, 1, ',', ' ') }} mm</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="machine_starts" class="block text-sm font-medium text-slate-700">Machine starts / restarts</label>
                        <input id="machine_starts" type="number" name="machine_starts" min="0" value="{{ old('machine_starts', 1) }}" required
                               class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <p class="mt-1.5 text-xs text-slate-500">Each start adds one rejected filter to material waste.</p>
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

                    <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Calculate and save</button>
                </form>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3.5 sm:px-5 sm:py-4">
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
                            <summary class="relative cursor-pointer list-none px-4 py-3 pr-10 transition hover:bg-slate-50 sm:px-5 sm:py-4 sm:pr-12">
                                <div class="grid grid-cols-2 items-center gap-x-3 gap-y-2.5 md:grid-cols-4 2xl:grid-cols-[1.1fr_1.4fr_.8fr_.9fr_.9fr]">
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
                                        <div class="mt-0.5 font-semibold text-slate-950">{{ number_format($item->total_roll_length_m, 1, ',', ' ') }} m</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-slate-500">Waste</div>
                                        <div class="mt-0.5 font-semibold {{ $item->waste_percent > 20 ? 'text-amber-700' : 'text-slate-950' }}">{{ number_format($item->waste_m2, 1, ',', ' ') }} m² · {{ number_format($item->waste_percent, 1, ',', ' ') }}%</div>
                                    </div>
                                    <svg class="absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 transition group-open:rotate-180 sm:right-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </summary>

                            <div class="border-t border-slate-100 bg-slate-50/70 px-4 py-4 sm:px-5 sm:py-5">
                                <div class="grid gap-4 sm:gap-5 lg:grid-cols-2">
                                    <div>
                                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pleat and cutting plan</h3>
                                        <dl class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                            <div><dt class="text-xs text-slate-500">Pleat step, mm</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($item->pleat_step_mm, 1, ',', ' ') }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Pleats / filter</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->pleats_per_filter ?: '—' }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Material / filter, m</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->material_length_per_filter_m > 0 ? number_format($item->material_length_per_filter_m, 1, ',', ' ') : '—' }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Machine starts</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->machine_starts }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Startup rejects</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->startup_rejects }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Filters / cut</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->filters_per_cut }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Cuts</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->cuts }}</dd></div>
                                            <div><dt class="text-xs text-slate-500">Empty positions</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ $item->empty_slots }}</dd></div>
                                        </dl>
                                    </div>

                                    <div>
                                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Material result</h3>
                                        <dl class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                            <div><dt class="text-xs text-slate-500">Material used</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($item->used_material_m2, 1, ',', ' ') }} m²</dd></div>
                                            <div><dt class="text-xs text-slate-500">Material in filters</dt><dd class="mt-0.5 text-sm font-medium text-emerald-700">{{ number_format($item->useful_material_m2, 1, ',', ' ') }} m²</dd></div>
                                            <div><dt class="text-xs text-slate-500">Waste</dt><dd class="mt-0.5 text-sm font-medium text-amber-700">{{ number_format($item->waste_m2, 1, ',', ' ') }} m²</dd></div>
                                            <div><dt class="text-xs text-slate-500">Useful roll equivalent</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($usefulRollLengthM, 1, ',', ' ') }} m</dd></div>
                                            <div><dt class="text-xs text-slate-500">Waste roll equivalent</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format($wasteRollLengthM, 1, ',', ' ') }} m</dd></div>
                                            <div><dt class="text-xs text-slate-500">Efficiency</dt><dd class="mt-0.5 text-sm font-medium text-slate-900">{{ number_format(100 - $item->waste_percent, 1, ',', ' ') }}%</dd></div>
                                        </dl>
                                    </div>
                                </div>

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
