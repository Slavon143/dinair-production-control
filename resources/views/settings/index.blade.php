<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-950">Settings</h1>
            <p class="mt-1 text-sm text-slate-500">Manage calculation parameters and production reference data.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if (session('status'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m5 12 4 4L19 6" />
                </svg>
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <div class="font-semibold text-red-900">Unable to save settings</div>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-950">Roll edge margins</h2>
                <p class="mt-1 text-sm text-slate-500">Reserve material on both sides to compensate for uneven roll edges.</p>
            </div>

            <form method="POST" action="{{ route('settings.margin.update') }}" class="grid gap-4 p-5 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] md:items-end">
                @csrf

                <div>
                    <label for="edge-margin-left" class="block text-sm font-medium text-slate-700">Left edge, mm</label>
                    <input id="edge-margin-left" type="number" name="edge_margin_left_mm" min="0" step="0.1" required
                           value="{{ old('edge_margin_left_mm', $edgeMarginLeftMm) }}"
                           class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="edge-margin-right" class="block text-sm font-medium text-slate-700">Right edge, mm</label>
                    <input id="edge-margin-right" type="number" name="edge_margin_right_mm" min="0" step="0.1" required
                           value="{{ old('edge_margin_right_mm', $edgeMarginRightMm) }}"
                           class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Save margins
                </button>
            </form>
        </section>

        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-950">Reference data</h2>
                <p class="mt-1 text-sm text-slate-500">Values available when creating production entries.</p>
            </div>

            <div class="grid items-start gap-6 xl:grid-cols-3">
                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-5 py-4">
                        <div>
                            <h3 class="font-semibold text-slate-950">Materials</h3>
                            <p class="mt-1 text-sm text-slate-500">Filter material classes.</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $materials->count() }}</span>
                    </div>

                    <form method="POST" action="{{ route('settings.materials.store') }}" class="flex gap-2 border-b border-slate-100 p-4">
                        @csrf
                        <label for="material-name" class="sr-only">Material name</label>
                        <input id="material-name" type="text" name="name" maxlength="50" required placeholder="For example, F7"
                               value="{{ old('name') }}"
                               class="min-w-0 flex-1 rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Add</button>
                    </form>

                    <div class="divide-y divide-slate-100">
                        @forelse ($materials as $material)
                            <div class="flex items-center justify-between gap-4 px-5 py-3.5">
                                <span class="text-sm font-medium text-slate-900">{{ $material->name }}</span>
                                <form method="POST" action="{{ route('settings.materials.delete', $material) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700" onclick="return confirm('Delete this material?')">Delete</button>
                                </form>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-sm text-slate-500">No materials configured.</div>
                        @endforelse
                    </div>
                </article>

                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-5 py-4">
                        <div>
                            <h3 class="font-semibold text-slate-950">Roll widths</h3>
                            <p class="mt-1 text-sm text-slate-500">Available roll dimensions.</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $rollWidths->count() }}</span>
                    </div>

                    <form method="POST" action="{{ route('settings.roll-widths.store') }}" class="flex gap-2 border-b border-slate-100 p-4">
                        @csrf
                        <label for="roll-width" class="sr-only">Roll width in millimeters</label>
                        <div class="relative min-w-0 flex-1">
                            <input id="roll-width" type="number" name="width_mm" min="1" required placeholder="606"
                                   value="{{ old('width_mm') }}"
                                   class="w-full rounded-lg border-slate-300 py-2 pl-3 pr-11 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs text-slate-400">mm</span>
                        </div>
                        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Add</button>
                    </form>

                    <div class="divide-y divide-slate-100">
                        @forelse ($rollWidths as $rollWidth)
                            <div class="flex items-center justify-between gap-4 px-5 py-3.5">
                                <span class="text-sm font-medium text-slate-900">{{ number_format($rollWidth->width_mm, 0, '.', ' ') }} mm</span>
                                <form method="POST" action="{{ route('settings.roll-widths.delete', $rollWidth) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700" onclick="return confirm('Delete this roll width?')">Delete</button>
                                </form>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-sm text-slate-500">No roll widths configured.</div>
                        @endforelse
                    </div>
                </article>

                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-5 py-4">
                        <div>
                            <h3 class="font-semibold text-slate-950">Pleat settings</h3>
                            <p class="mt-1 text-sm text-slate-500">Height and matching pleat step.</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $pleatSettings->count() }}</span>
                    </div>

                    <form method="POST" action="{{ route('settings.pleat-settings.store') }}" class="border-b border-slate-100 p-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="pleat-height" class="block text-xs font-medium text-slate-600">Height, mm</label>
                                <input id="pleat-height" type="number" name="height_mm" min="1" required placeholder="45"
                                       value="{{ old('height_mm') }}"
                                       class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="pleat-step" class="block text-xs font-medium text-slate-600">Step, mm</label>
                                <input id="pleat-step" type="number" name="step_mm" min="0.01" step="0.01" required placeholder="5.30"
                                       value="{{ old('step_mm') }}"
                                       class="mt-1.5 w-full rounded-lg border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>
                        <button type="submit" class="mt-3 w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Add pleat setting</button>
                    </form>

                    <div class="divide-y divide-slate-100">
                        @forelse ($pleatSettings as $setting)
                            <div class="flex items-center justify-between gap-4 px-5 py-3.5">
                                <div>
                                    <div class="text-sm font-medium text-slate-900">{{ number_format($setting->height_mm, 0) }} mm height</div>
                                    <div class="mt-0.5 text-xs text-slate-500">{{ number_format($setting->step_mm, 2) }} mm step</div>
                                </div>
                                <form method="POST" action="{{ route('settings.pleat-settings.delete', $setting) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700" onclick="return confirm('Delete this pleat setting?')">Delete</button>
                                </form>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-sm text-slate-500">No pleat settings configured.</div>
                        @endforelse
                    </div>
                </article>
            </div>
        </section>
    </div>
</x-app-layout>
