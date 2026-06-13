<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-widest text-slate-500">
                    Production Control
                </div>

                <h2 class="mt-1 text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">
                    Pleat Production Calculator
                </h2>

                <p class="mt-1 max-w-2xl text-sm text-slate-500">
                    Roll consumption, material efficiency and waste tracking for filter production.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-wrap">
                <a href="{{ route('settings.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Settings
                </a>

                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-slate-800">
                    Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 sm:space-y-8">

        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 shadow-sm sm:p-5">
                <div class="mb-2 font-black uppercase tracking-wide text-red-900">
                    Validation error
                </div>

                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

            <section class="overflow-hidden rounded-2xl bg-slate-950 shadow-xl sm:rounded-3xl">
                <div class="grid gap-6 p-5 sm:p-8 lg:grid-cols-2 lg:items-start">
                    <div>
                        <div class="inline-flex rounded-full border border-white/10 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-slate-300">
                            Calculation method
                        </div>

                        <h1 class="mt-5 text-2xl font-black tracking-tight text-white sm:text-4xl">
                            Pleated filter material calculation
                        </h1>

                        <p class="mt-4 max-w-4xl text-sm leading-7 text-slate-300 sm:text-base sm:leading-8">
                            The system calculates material consumption from roll width, production quantity,
                            filter size, pleat height and pleat step. Roll length is shown in linear meters,
                            while used, useful and waste material are shown in square meters.
                        </p>

                        <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                                <div class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                    Step 1
                                </div>
                                <div class="mt-1 text-sm font-bold text-white">
                                    Pleats = Length ÷ Step
                                </div>
                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                                <div class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                    Step 2
                                </div>
                                <div class="mt-1 text-sm font-bold text-white">
                                    Material = Pleats × 2 × Height
                                </div>
                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                                <div class="text-xs font-bold uppercase tracking-wide text-slate-400">
                                    Step 3
                                </div>
                                <div class="mt-1 text-sm font-bold text-white">
                                    Waste = Used − Useful
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="text-xs font-black uppercase tracking-widest text-slate-400">
                                Full formula
                            </div>

                            <div class="mt-3 grid gap-2 text-sm font-semibold text-slate-200 sm:grid-cols-2">
                                <div>Working Width = Roll Width − Margin</div>
                                <div>Filters per Cut = floor(Working Width ÷ Filter Width)</div>
                                <div>Cuts = ceil(Quantity ÷ Filters per Cut)</div>
                                <div>Pleats = Filter Length ÷ Pleat Step</div>
                                <div>Material per Filter = Pleats × 2 × Pleat Height</div>
                                <div>Total Roll Length = Cuts × Material per Filter</div>
                                <div>Used Material = Roll Width × Total Roll Length</div>
                                <div>Useful Material = Quantity × Filter Width × Material per Filter</div>
                                <div>Waste = Used Material − Useful Material</div>
                                <div>Waste % = Waste ÷ Used Material × 100</div>
                            </div>
                        </div>
                    </div>

                    <form method="GET"
                          action="{{ route('pleat.index') }}"
                          class="rounded-2xl border border-white/10 bg-white/10 p-4 shadow-lg sm:p-5">
                        <label class="block text-sm font-bold text-slate-200">
                            Production date
                        </label>

                        <input
                            type="date"
                            name="date"
                            value="{{ $date }}"
                            class="mt-2 w-full rounded-xl border-0 bg-white px-4 py-3 text-slate-950 shadow-sm focus:ring-4 focus:ring-blue-500/30"
                        >

                        <button class="mt-4 w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-black text-white shadow-lg transition hover:bg-blue-700">
                            Load production day
                        </button>
                    </form>
                </div>
            </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4">
                <div class="text-xs font-black uppercase tracking-widest text-blue-700">
                    Data filter
                </div>
                <h3 class="mt-1 text-lg font-black text-slate-950">
                    Filter production records
                </h3>
            </div>

            <form method="GET" action="{{ route('pleat.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-5">
                <div>
                    <label class="block text-sm font-black text-slate-700">Date</label>
                    <input
                        type="date"
                        name="date"
                        value="{{ $date }}"
                        class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold"
                    >
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700">Material</label>
                    <select name="material_id" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold">
                        <option value="">All materials</option>
                        @foreach ($materials as $material)
                            <option value="{{ $material->id }}" @selected(($filters['material_id'] ?? null) == $material->id)>
                                {{ $material->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700">Roll width</label>
                    <select name="roll_width_id" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold">
                        <option value="">All rolls</option>
                        @foreach ($rollWidths as $rollWidth)
                            <option value="{{ $rollWidth->id }}" @selected(($filters['roll_width_id'] ?? null) == $rollWidth->id)>
                                {{ $rollWidth->width_mm }} mm
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700">Pleat height</label>
                    <select name="height_mm" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold">
                        <option value="">All heights</option>
                        @foreach ($pleatSettings as $setting)
                            <option value="{{ $setting->height_mm }}" @selected(($filters['height_mm'] ?? null) == $setting->height_mm)>
                                {{ $setting->height_mm }} mm
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button class="w-full rounded-xl bg-slate-950 px-4 py-3 text-sm font-black text-white hover:bg-blue-700">
                        Filter
                    </button>

                    <a href="{{ route('pleat.index', ['date' => $date]) }}"
                       class="rounded-xl border border-slate-300 px-4 py-3 text-sm font-black text-slate-700 hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-black uppercase tracking-wide text-slate-400">Filters produced</div>
                <div class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">
                    {{ $summary['quantity'] }}
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-black uppercase tracking-wide text-slate-400">Roll length</div>
                <div class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">
                    {{ number_format($summary['total_roll_length_m'], 3, '.', ' ') }}
                </div>
                <div class="mt-1 text-sm font-bold text-slate-400">m</div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-black uppercase tracking-wide text-slate-400">Material used</div>
                <div class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">
                    {{ number_format($summary['used_material_m2'], 3, '.', ' ') }}
                </div>
                <div class="mt-1 text-sm font-bold text-slate-400">m²</div>
            </div>

            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                <div class="text-xs font-black uppercase tracking-wide text-emerald-700">Useful material</div>
                <div class="mt-3 text-3xl font-black tracking-tight text-emerald-800 sm:text-4xl">
                    {{ number_format($summary['useful_material_m2'], 3, '.', ' ') }}
                </div>
                <div class="mt-1 text-sm font-bold text-emerald-700">m² converted into product</div>
            </div>

            <div class="rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                <div class="text-xs font-black uppercase tracking-wide text-red-700">Waste</div>
                <div class="mt-3 text-3xl font-black tracking-tight text-red-700 sm:text-4xl">
                    {{ number_format($summary['waste_m2'], 3, '.', ' ') }}
                </div>
                <div class="mt-1 text-sm font-bold text-red-700">m² production waste</div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:rounded-3xl">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-5 sm:px-6">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="text-xs font-black uppercase tracking-widest text-blue-700">
                            Calculation input
                        </div>

                        <h3 class="mt-1 text-xl font-black text-slate-950">
                            New production batch
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Register one batch for the selected production date.
                        </p>
                    </div>

                    <div class="inline-flex w-fit rounded-full bg-white px-4 py-2 text-sm font-bold text-slate-600 shadow-sm ring-1 ring-slate-200">
                        Date: {{ $date }}
                    </div>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('pleat.store') }}"
                  class="grid grid-cols-1 gap-5 p-5 sm:p-6 md:grid-cols-2 xl:grid-cols-4">
                @csrf

                <input type="hidden" name="production_date" value="{{ $date }}">

                <div>
                    <label class="block text-sm font-black text-slate-700">Material</label>
                    <select name="material_id" class="mt-2 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm">
                        @foreach ($materials as $material)
                            <option value="{{ $material->id }}" @selected(old('material_id') == $material->id)>
                                {{ $material->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700">Roll width</label>
                    <select name="roll_width_id" class="mt-2 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm">
                        @foreach ($rollWidths as $rollWidth)
                            <option value="{{ $rollWidth->id }}" @selected(old('roll_width_id') == $rollWidth->id)>
                                {{ $rollWidth->width_mm }} mm
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700">Quantity</label>
                    <input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}"
                           class="mt-2 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700">Pleat height / step</label>
                    <select name="height_mm" class="mt-2 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm">
                        @foreach ($pleatSettings as $setting)
                            <option value="{{ $setting->height_mm }}" @selected(old('height_mm') == $setting->height_mm)>
                                {{ $setting->height_mm }} mm — {{ $setting->step_mm }} mm step
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700">Filter width, mm</label>
                    <input type="number" name="filter_width_mm" min="1" step="0.1" value="{{ old('filter_width_mm', 200) }}"
                           class="mt-2 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-black text-slate-700">Filter length, mm</label>
                    <input type="number" name="filter_length_mm" min="1" step="0.1" value="{{ old('filter_length_mm', 500) }}"
                           class="mt-2 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm">
                </div>

                <div class="flex items-end md:col-span-2">
                    <button class="w-full rounded-2xl bg-slate-950 px-6 py-4 text-sm font-black uppercase tracking-wide text-white shadow-lg transition hover:bg-blue-700">
                        Calculate & Save Batch
                    </button>
                </div>
            </form>
        </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:rounded-3xl">
                <div class="border-b border-slate-200 bg-white px-5 py-5 sm:px-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <div class="text-xs font-black uppercase tracking-widest text-blue-700">
                                Production history
                            </div>

                            <h3 class="mt-1 text-xl font-black text-slate-950">
                                Production records
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Saved production calculations for {{ $date }}.
                            </p>
                        </div>

                        <div class="inline-flex w-fit rounded-full bg-slate-100 px-4 py-2 text-sm font-black text-slate-700">
                            {{ $items->count() }} records
                        </div>
                    </div>

                    <div class="mt-5 rounded-2xl border border-blue-100 bg-blue-50 p-4">
                        <div class="text-xs font-black uppercase tracking-wide text-blue-700">
                            Column explanation
                        </div>

                        <div class="mt-3 grid gap-3 text-sm md:grid-cols-2 xl:grid-cols-4">
                            <div>
                                <div class="font-black text-slate-900">
                                    Roll Consumed (m)
                                </div>
                                <div class="text-slate-600">
                                    Linear meters unwound from the roll.
                                </div>
                            </div>

                            <div>
                                <div class="font-black text-slate-900">
                                    Material Used (m²)
                                </div>
                                <div class="text-slate-600">
                                    Total roll area consumed.
                                </div>
                            </div>

                            <div>
                                <div class="font-black text-slate-900">
                                    Material In Filters (m²)
                                </div>
                                <div class="text-slate-600">
                                    Material converted into finished filters.
                                </div>
                            </div>

                            <div>
                                <div class="font-black text-slate-900">
                                    Material Waste (m²)
                                </div>
                                <div class="text-slate-600">
                                    Material that did not become finished filters.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Mobile records --}}
                <div class="space-y-3 p-4 md:hidden">
                    @forelse ($items as $item)
                        @php
                            $wasteClass = $item->waste_percent > 10
                                ? 'bg-red-100 text-red-800 ring-red-200'
                                : 'bg-emerald-100 text-emerald-800 ring-emerald-200';
                        @endphp

                        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <div class="truncate text-lg font-black text-slate-950">
                                            {{ $item->material->name }}
                                        </div>

                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-black text-slate-700">
                                Roll {{ $item->rollWidth->width_mm }} mm
                            </span>
                                    </div>

                                    <div class="mt-1 text-xs font-bold uppercase tracking-wide text-slate-400">
                                        Production batch
                                    </div>
                                </div>

                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-black ring-1 {{ $wasteClass }}">
                        {{ number_format($item->waste_percent, 2, '.', ' ') }}% waste
                    </span>
                            </div>

                            <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Quantity</div>
                                    <div class="font-black text-slate-950">
                                        {{ $item->quantity }}
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Pleat Height</div>
                                    <div class="font-black text-slate-950">
                                        {{ number_format($item->height_mm, 0) }} mm
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Filter Width</div>
                                    <div class="font-black text-slate-950">
                                        {{ number_format($item->filter_width_mm, 0) }} mm
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Filter Length</div>
                                    <div class="font-black text-slate-950">
                                        {{ number_format($item->filter_length_mm, 0) }} mm
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Pleat Step</div>
                                    <div class="font-black text-slate-950">
                                        {{ number_format($item->pleat_step_mm, 2, '.', ' ') }} mm
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Filters / Cut</div>
                                    <div class="font-black text-slate-950">
                                        {{ $item->filters_per_cut }}
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Cuts</div>
                                    <div class="font-black text-slate-950">
                                        {{ $item->cuts }}
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Empty Slots</div>
                                    <div class="font-black text-slate-950">
                                        {{ $item->empty_slots }}
                                    </div>
                                </div>

                                <div class="rounded-xl bg-blue-50 px-3 py-2">
                                    <div class="text-xs font-bold text-blue-700">Roll Consumed</div>
                                    <div class="font-black text-blue-900">
                                        {{ number_format($item->total_roll_length_m, 3, '.', ' ') }} m
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-3 py-2">
                                    <div class="text-xs font-bold text-slate-400">Material Used</div>
                                    <div class="font-black text-slate-950">
                                        {{ number_format($item->used_material_m2, 3, '.', ' ') }} m²
                                    </div>
                                </div>

                                <div class="rounded-xl bg-emerald-50 px-3 py-2">
                                    <div class="text-xs font-bold text-emerald-700">Material In Filters</div>
                                    <div class="font-black text-emerald-800">
                                        {{ number_format($item->useful_material_m2, 3, '.', ' ') }} m²
                                    </div>
                                </div>

                                <div class="rounded-xl bg-red-50 px-3 py-2">
                                    <div class="text-xs font-bold text-red-700">Material Waste</div>
                                    <div class="font-black text-red-800">
                                        {{ number_format($item->waste_m2, 3, '.', ' ') }} m²
                                    </div>
                                </div>
                            </div>

                            <form method="POST"
                                  action="{{ route('pleat.destroy', $item) }}"
                                  class="mt-3">
                                @csrf
                                @method('DELETE')

                                <button
                                    class="w-full rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-black text-red-700 transition hover:bg-red-50"
                                    onclick="return confirm('Delete this production record?')">
                                    Delete record
                                </button>
                            </form>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                            <div class="text-lg font-black text-slate-900">
                                No production records
                            </div>

                            <p class="mt-2 text-sm text-slate-500">
                                There are no saved calculations for this production date yet.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Desktop table --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="min-w-full text-sm">
                        <thead>
                        <tr class="border-b border-slate-200 bg-slate-950 text-left text-xs font-black uppercase tracking-wide text-slate-300">
                            <th class="px-4 py-4">Material</th>
                            <th class="px-4 py-4">Roll Width</th>
                            <th class="px-4 py-4">Quantity</th>
                            <th class="px-4 py-4">Pleat Height</th>
                            <th class="px-4 py-4">Filter Width</th>
                            <th class="px-4 py-4">Filter Length</th>
                            <th class="px-4 py-4">Pleat Step</th>
                            <th class="px-4 py-4">Filters / Cut</th>
                            <th class="px-4 py-4">Cuts</th>
                            <th class="px-4 py-4">Empty Slots</th>
                            <th class="px-4 py-4">Roll Consumed (m)</th>
                            <th class="px-4 py-4">Material Used (m²)</th>
                            <th class="px-4 py-4">Material In Filters (m²)</th>
                            <th class="px-4 py-4">Material Waste (m²)</th>
                            <th class="px-4 py-4">Waste %</th>
                            <th class="px-4 py-4"></th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($items as $item)
                            @php
                                $wasteClass = $item->waste_percent > 10
                                    ? 'bg-red-100 text-red-800 ring-red-200'
                                    : 'bg-emerald-100 text-emerald-800 ring-emerald-200';
                            @endphp

                            <tr class="transition hover:bg-blue-50">
                                <td class="whitespace-nowrap px-4 py-4 font-black text-slate-950">
                                    {{ $item->material->name }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-semibold text-slate-700">
                                    {{ $item->rollWidth->width_mm }} mm
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-black text-slate-950">
                                    {{ $item->quantity }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">
                                    {{ number_format($item->height_mm, 0) }} mm
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">
                                    {{ number_format($item->filter_width_mm, 0) }} mm
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">
                                    {{ number_format($item->filter_length_mm, 0) }} mm
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">
                                    {{ number_format($item->pleat_step_mm, 2, '.', ' ') }} mm
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-bold text-slate-800">
                                    {{ $item->filters_per_cut }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-bold text-slate-800">
                                    {{ $item->cuts }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4">
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-black text-slate-700">
                                {{ $item->empty_slots }}
                            </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-black text-blue-700">
                                    {{ number_format($item->total_roll_length_m, 3, '.', ' ') }} m
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-bold text-slate-700">
                                    {{ number_format($item->used_material_m2, 3, '.', ' ') }} m²
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-black text-emerald-700">
                                    {{ number_format($item->useful_material_m2, 3, '.', ' ') }} m²
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-black text-red-700">
                                    {{ number_format($item->waste_m2, 3, '.', ' ') }} m²
                                </td>

                                <td class="whitespace-nowrap px-4 py-4">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-black ring-1 {{ $wasteClass }}">
                                {{ number_format($item->waste_percent, 2, '.', ' ') }}%
                            </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-right">
                                    <form method="POST" action="{{ route('pleat.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button class="rounded-xl border border-red-200 bg-white px-3 py-2 text-xs font-black text-red-700 transition hover:bg-red-50"
                                                onclick="return confirm('Delete this production record?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="16" class="px-6 py-16 text-center">
                                    <div class="text-lg font-black text-slate-900">
                                        No production records
                                    </div>

                                    <p class="mt-2 text-sm text-slate-500">
                                        There are no saved calculations for this production date yet.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 bg-slate-50 px-5 py-5 sm:px-6">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div>
                            <div class="text-xs font-black uppercase tracking-wide text-slate-400">
                                Production Records
                            </div>
                            <div class="mt-1 text-xl font-black text-slate-950">
                                {{ $items->count() }}
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-black uppercase tracking-wide text-slate-400">
                                Filters Produced
                            </div>
                            <div class="mt-1 text-xl font-black text-slate-950">
                                {{ $summary['quantity'] }}
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-black uppercase tracking-wide text-slate-400">
                                Total Material Used
                            </div>
                            <div class="mt-1 text-xl font-black text-blue-700">
                                {{ number_format($summary['used_material_m2'], 3, '.', ' ') }} m²
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-black uppercase tracking-wide text-slate-400">
                                Total Material Waste
                            </div>
                            <div class="mt-1 text-xl font-black text-red-700">
                                {{ number_format($summary['waste_m2'], 3, '.', ' ') }} m²
                            </div>
                        </div>
                    </div>
                </div>
            </section>
    </div>
</x-app-layout>
