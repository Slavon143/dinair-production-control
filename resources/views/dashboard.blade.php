<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-950">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-500">Production overview and recent activity.</p>
            </div>
            <a href="{{ route('pleat.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                New production entry
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-900">Today</h2>
                <span class="text-sm text-slate-500">{{ $today }}</span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @php
                    $cards = [
                        ['label' => 'Production records', 'value' => number_format($metrics['records'], 0, '.', ' '), 'note' => number_format($metrics['quantity'], 0, '.', ' ').' filters', 'color' => 'text-blue-600', 'background' => 'bg-blue-50'],
                        ['label' => 'Roll consumed', 'value' => number_format($metrics['roll_length_m'], 3, '.', ' ').' m', 'note' => number_format($metrics['used_material_m2'], 3, '.', ' ').' m² used', 'color' => 'text-violet-600', 'background' => 'bg-violet-50'],
                        ['label' => 'Useful material', 'value' => number_format($metrics['useful_material_m2'], 3, '.', ' ').' m²', 'note' => number_format($metrics['efficiency_percent'], 1, '.', ' ').'% efficiency', 'color' => 'text-emerald-600', 'background' => 'bg-emerald-50'],
                        ['label' => 'Production waste', 'value' => number_format($metrics['waste_m2'], 3, '.', ' ').' m²', 'note' => 'Total for selected day', 'color' => 'text-amber-600', 'background' => 'bg-amber-50'],
                    ];
                @endphp

                @foreach ($cards as $card)
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-sm font-medium text-slate-500">{{ $card['label'] }}</div>
                                <div class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">{{ $card['value'] }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $card['note'] }}</div>
                            </div>
                            <div class="h-2.5 w-2.5 rounded-full {{ $card['background'] }} {{ $card['color'] }} ring-4 ring-current ring-opacity-10"></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-200 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-950">Material trend</h2>
                    <p class="mt-0.5 text-sm text-slate-500">
                        {{ $productionTrendStart }} — {{ $productionTrendEnd }}
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-5">
                    <div class="flex items-center gap-4 text-xs text-slate-600">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-sm bg-emerald-500"></span>
                            Useful material
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-sm bg-amber-400"></span>
                            Waste
                        </div>
                    </div>

                    <form method="GET" action="{{ route('dashboard') }}">
                        <label for="trend-range" class="sr-only">Chart period</label>
                        <select id="trend-range" name="trend_range" onchange="this.form.submit()"
                                class="rounded-lg border-slate-300 py-2 pl-3 pr-9 text-sm font-medium text-slate-700 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach ($trendRangeOptions as $value => $label)
                                <option value="{{ $value }}" @selected($trendRange === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            <div class="overflow-x-auto px-5 py-5">
                <div class="min-w-[720px]">
                    <div class="grid grid-cols-[58px_minmax(0,1fr)] gap-3">
                        <div class="flex h-56 flex-col justify-between pb-0.5 text-right text-xs text-slate-400">
                            <span>{{ number_format($productionTrendMax, 1, '.', ' ') }}</span>
                            <span>{{ number_format($productionTrendMax / 2, 1, '.', ' ') }}</span>
                            <span>0 m²</span>
                        </div>

                        <div>
                            <div class="relative h-56">
                                <div class="absolute inset-x-0 top-0 border-t border-dashed border-slate-200"></div>
                                <div class="absolute inset-x-0 top-1/2 border-t border-dashed border-slate-200"></div>
                                <div class="absolute inset-x-0 bottom-0 border-t border-slate-200"></div>

                                <div class="relative z-10 flex h-full items-end gap-2 px-1">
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
                                            <div class="flex w-full max-w-9 flex-col overflow-hidden rounded-t-sm bg-slate-100 transition hover:opacity-80"
                                                 style="height: {{ $barHeight }}%"
                                                 title="{{ $point['title'] }} — used {{ number_format($point['used_material_m2'], 3, '.', ' ') }} m², useful {{ number_format($point['useful_material_m2'], 3, '.', ' ') }} m², waste {{ number_format($point['waste_m2'], 3, '.', ' ') }} m²"
                                                 aria-label="{{ $point['title'] }}: {{ number_format($point['used_material_m2'], 3, '.', ' ') }} square meters used">
                                                <div class="bg-amber-400" style="height: {{ $wasteShare }}%"></div>
                                                <div class="bg-emerald-500" style="height: {{ $usefulShare }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-2 flex gap-2 px-1">
                                @foreach ($productionTrend as $point)
                                    <div class="flex-1 text-center text-[11px] text-slate-400">
                                        {{ $productionTrend->count() > 20 && $loop->index % 2 !== 0 ? '' : $point['label'] }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-950">Recent production</h2>
                        <p class="mt-0.5 text-sm text-slate-500">Latest saved entries across all dates.</p>
                    </div>
                    <a href="{{ route('pleat.index', ['all_time' => 1]) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">View all</a>
                </div>

                <div class="overflow-x-auto">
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
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right text-slate-600">{{ number_format($production->total_roll_length_m, 3, '.', ' ') }} m</td>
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

            <aside class="space-y-6">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-950">Reference data</h2>
                    <dl class="mt-4 divide-y divide-slate-100">
                        <div class="flex items-center justify-between py-3 first:pt-0">
                            <dt class="text-sm text-slate-500">Materials</dt>
                            <dd class="text-sm font-semibold text-slate-950">{{ $referenceCounts['materials'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-sm text-slate-500">Roll widths</dt>
                            <dd class="text-sm font-semibold text-slate-950">{{ $referenceCounts['roll_widths'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-3 pb-0">
                            <dt class="text-sm text-slate-500">Pleat settings</dt>
                            <dd class="text-sm font-semibold text-slate-950">{{ $referenceCounts['pleat_settings'] }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('settings.index') }}" class="mt-5 inline-flex text-sm font-semibold text-blue-600 hover:text-blue-700">Manage settings</a>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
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
