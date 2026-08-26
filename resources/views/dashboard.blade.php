<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-950 sm:text-2xl">Dashboard</h1>
                <p class="mt-1 hidden text-sm text-slate-500 sm:block">Production overview and recent activity.</p>
            </div>
            <a href="{{ route('pleat.index') }}"
               class="hidden items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 sm:inline-flex">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                New production entry
            </a>
        </div>
    </x-slot>

    <div class="space-y-4 sm:space-y-6">
        <section>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-900">Today</h2>
                <span class="text-sm text-slate-500">{{ $today }}</span>
            </div>

            <div class="grid grid-cols-2 gap-2 sm:gap-4 xl:grid-cols-4">
                @php
                    $cards = [
                        ['label' => 'Production records', 'value' => number_format($metrics['records'], 0, '.', ' '), 'note' => number_format($metrics['quantity'], 0, '.', ' ').' filters', 'color' => 'text-blue-600', 'background' => 'bg-blue-50'],
                        ['label' => 'Roll consumed', 'value' => number_format($metrics['roll_length_m'], 1, ',', ' ').' m', 'note' => number_format($metrics['used_material_m2'], 1, ',', ' ').' m² used', 'color' => 'text-violet-600', 'background' => 'bg-violet-50'],
                        ['label' => 'Useful material', 'value' => number_format($metrics['useful_material_m2'], 1, ',', ' ').' m²', 'note' => number_format($metrics['efficiency_percent'], 1, ',', ' ').'% efficiency', 'color' => 'text-emerald-600', 'background' => 'bg-emerald-50'],
                        ['label' => 'Production waste', 'value' => number_format($metrics['waste_m2'], 1, ',', ' ').' m²', 'note' => 'Total for selected day', 'color' => 'text-amber-600', 'background' => 'bg-amber-50'],
                    ];
                @endphp

                @foreach ($cards as $card)
                    <article class="min-w-0 rounded-xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5">
                        <div class="flex items-start justify-between gap-2 sm:gap-4">
                            <div class="min-w-0">
                                <div class="truncate text-xs font-medium text-slate-500 sm:text-sm">{{ $card['label'] }}</div>
                                <div class="mt-1 whitespace-nowrap text-base font-semibold tracking-tight text-slate-950 sm:mt-2 sm:text-2xl">{{ $card['value'] }}</div>
                                <div class="mt-1 hidden text-xs text-slate-500 sm:block">{{ $card['note'] }}</div>
                            </div>
                            <div class="h-2 w-2 shrink-0 rounded-full {{ $card['background'] }} {{ $card['color'] }} ring-2 ring-current ring-opacity-10 sm:h-2.5 sm:w-2.5 sm:ring-4"></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section x-data="{ open: window.matchMedia('(min-width: 640px)').matches }"
                 class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3.5 sm:px-5 sm:py-4">
                <div class="flex min-w-0 items-center gap-2">
                    <div class="min-w-0">
                    <h2 class="font-semibold text-slate-950">Material trend</h2>
                    <p class="mt-0.5 truncate text-xs text-slate-500 sm:text-sm">
                        {{ $productionTrendStart }} — {{ $productionTrendEnd }}
                    </p>
                    </div>
                    <button type="button" @click="open = ! open" :aria-expanded="open" aria-label="Toggle material trend" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 sm:hidden">
                        <svg class="h-5 w-5 transition" :class="open && 'rotate-180'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="shrink-0">
                    <label for="trend-range" class="sr-only">Chart period</label>
                    <select id="trend-range" name="trend_range" onchange="this.form.submit()"
                            class="rounded-lg border-slate-300 py-1.5 pl-2.5 pr-8 text-xs font-medium text-slate-700 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:py-2 sm:pl-3 sm:pr-9 sm:text-sm">
                        @foreach ($trendRangeOptions as $value => $label)
                            <option value="{{ $value }}" @selected($trendRange === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div x-show="open" x-cloak>
                <div class="flex items-center gap-4 px-4 pt-3 text-xs text-slate-600 sm:justify-end sm:px-5 sm:pt-4">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-sm bg-emerald-500"></span>
                        Useful material
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-sm bg-amber-400"></span>
                        Waste
                    </div>
                </div>

                <div class="px-3 py-4 sm:px-5 sm:py-5">
                <div class="w-full">
                    <div class="grid grid-cols-[38px_minmax(0,1fr)] gap-2 sm:grid-cols-[58px_minmax(0,1fr)] sm:gap-3">
                        <div class="flex h-40 flex-col justify-between pb-0.5 text-right text-[10px] text-slate-400 sm:h-56 sm:text-xs">
                            <span>{{ number_format($productionTrendMax, 1, ',', ' ') }}</span>
                            <span>{{ number_format($productionTrendMax / 2, 1, ',', ' ') }}</span>
                            <span>0 m²</span>
                        </div>

                        <div>
                            <div class="relative h-40 sm:h-56">
                                <div class="absolute inset-x-0 top-0 border-t border-dashed border-slate-200"></div>
                                <div class="absolute inset-x-0 top-1/2 border-t border-dashed border-slate-200"></div>
                                <div class="absolute inset-x-0 bottom-0 border-t border-slate-200"></div>

                                <div class="relative z-10 flex h-full items-end gap-0.5 px-0.5 sm:gap-2 sm:px-1">
                                    @foreach ($productionTrend as $point)
                                        @php
                                            $barHeight = $point['used_material_m2'] > 0
                                                ? max(2, ($point['used_material_m2'] / $productionTrendMax) * 100)
                                                : 0;
                                            $usefulShare = $point['used_material_m2'] > 0
                                                ? ($point['useful_material_m2'] / $point['used_material_m2']) * 100
                                                : 0;
                                            $wasteShare = $point['used_material_m2'] > 0
                                                ? ($point['waste_m2'] / $point['used_material_m2']) * 100
                                                : 0;
                                        @endphp

                                        <div class="flex h-full flex-1 items-end justify-center">
                                            <div class="flex w-full max-w-5 flex-col overflow-hidden rounded-t-sm bg-slate-100 transition hover:opacity-80 sm:max-w-9"
                                                 style="height: {{ $barHeight }}%"
                                                 title="{{ $point['title'] }} — used {{ number_format($point['used_material_m2'], 1, ',', ' ') }} m², useful {{ number_format($point['useful_material_m2'], 1, ',', ' ') }} m², waste {{ number_format($point['waste_m2'], 1, ',', ' ') }} m²"
                                                 aria-label="{{ $point['title'] }}: {{ number_format($point['used_material_m2'], 1, ',', ' ') }} square meters used">
                                                <div class="bg-amber-400" style="height: {{ $wasteShare }}%"></div>
                                                <div class="bg-emerald-500" style="height: {{ $usefulShare }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-2 flex gap-0.5 px-0.5 sm:gap-2 sm:px-1">
                                @foreach ($productionTrend as $point)
                                    <div class="min-w-0 flex-1 text-center text-[9px] text-slate-400 sm:text-[11px]">
                                        <span class="{{ $loop->index % 4 !== 0 ? 'hidden sm:inline' : '' }}">
                                            {{ $productionTrend->count() > 20 && $loop->index % 2 !== 0 ? '' : $point['label'] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>

        <section class="grid gap-4 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3.5 sm:px-5 sm:py-4">
                    <div>
                        <h2 class="font-semibold text-slate-950">Recent production</h2>
                        <p class="mt-0.5 hidden text-sm text-slate-500 sm:block">Latest saved entries across all dates.</p>
                    </div>
                    <a href="{{ route('pleat.index', ['all_time' => 1]) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">View all</a>
                </div>

                <div class="divide-y divide-slate-100 sm:hidden">
                    @forelse ($recentProductions as $production)
                        <div class="grid grid-cols-[minmax(0,1fr)_auto] gap-x-3 gap-y-1.5 px-4 py-3">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-slate-950">{{ $production->material->name }} · {{ number_format($production->rollWidth->width_mm, 0, '.', ' ') }} mm</div>
                                <div class="mt-0.5 truncate text-xs text-slate-500">{{ $production->production_date }} · {{ number_format($production->height_mm, 0) }} × {{ number_format($production->filter_width_mm, 0) }} × {{ number_format($production->filter_length_mm, 0) }} mm</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-semibold text-slate-950">{{ number_format($production->quantity, 0, '.', ' ') }}</div>
                                <div class="mt-0.5 text-xs text-slate-500">{{ number_format($production->total_roll_length_m, 1, ',', ' ') }} m</div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center text-sm text-slate-500">No production records yet.</div>
                    @endforelse
                </div>

                <div class="hidden overflow-x-auto sm:block">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Material / roll</th>
                                <th class="px-5 py-3">Specification</th>
                                <th class="px-5 py-3 text-right">Quantity</th>
                                <th class="px-5 py-3 text-right">Roll length</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentProductions as $production)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $production->production_date }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        <span class="font-medium text-slate-900">{{ $production->material->name }}</span>
                                        <span class="text-slate-400"> · </span>
                                        <span class="text-slate-600">{{ number_format($production->rollWidth->width_mm, 0, '.', ' ') }} mm</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ number_format($production->height_mm, 0) }} × {{ number_format($production->filter_width_mm, 0) }} × {{ number_format($production->filter_length_mm, 0) }} mm</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right font-medium text-slate-900">{{ number_format($production->quantity, 0, '.', ' ') }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right text-slate-600">{{ number_format($production->total_roll_length_m, 1, ',', ' ') }} m</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">No production records yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <aside class="space-y-4 sm:space-y-6">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h2 class="font-semibold text-slate-950">Reference data</h2>
                    <dl class="mt-3 grid grid-cols-3 divide-x divide-slate-100 sm:mt-4 sm:block sm:divide-x-0 sm:divide-y xl:block">
                        <div class="flex flex-col items-center gap-1 px-2 text-center sm:flex-row sm:justify-between sm:px-0 sm:py-3 sm:text-left sm:first:pt-0">
                            <dt class="text-xs text-slate-500 sm:text-sm">Materials</dt>
                            <dd class="text-sm font-semibold text-slate-950">{{ $referenceCounts['materials'] }}</dd>
                        </div>
                        <div class="flex flex-col items-center gap-1 px-2 text-center sm:flex-row sm:justify-between sm:px-0 sm:py-3 sm:text-left">
                            <dt class="text-xs text-slate-500 sm:text-sm">Roll widths</dt>
                            <dd class="text-sm font-semibold text-slate-950">{{ $referenceCounts['roll_widths'] }}</dd>
                        </div>
                        <div class="flex flex-col items-center gap-1 px-2 text-center sm:flex-row sm:justify-between sm:px-0 sm:py-3 sm:pb-0 sm:text-left">
                            <dt class="text-xs text-slate-500 sm:text-sm">Pleat settings</dt>
                            <dd class="text-sm font-semibold text-slate-950">{{ $referenceCounts['pleat_settings'] }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('settings.index') }}" class="mt-4 inline-flex text-sm font-semibold text-blue-600 hover:text-blue-700 sm:mt-5">Manage settings</a>
                </div>

                <div class="hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:block">
                    <h2 class="font-semibold text-slate-950">Quick actions</h2>
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('pleat.index', ['date' => $today]) }}" class="flex items-center justify-between rounded-lg border border-slate-200 px-3.5 py-3 text-sm font-medium text-slate-700 hover:border-blue-200 hover:bg-blue-50/50 hover:text-blue-700">
                            Open today’s production
                            <span aria-hidden="true">→</span>
                        </a>
                        <a href="{{ route('settings.index') }}" class="flex items-center justify-between rounded-lg border border-slate-200 px-3.5 py-3 text-sm font-medium text-slate-700 hover:border-blue-200 hover:bg-blue-50/50 hover:text-blue-700">
                            Update calculation settings
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </aside>
        </section>
    </div>
</x-app-layout>
