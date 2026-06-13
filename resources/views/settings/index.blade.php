<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-widest text-slate-500">
                    Production Configuration
                </div>

                <h2 class="mt-1 text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">
                    Production Settings
                </h2>

                <p class="mt-1 max-w-2xl text-sm text-slate-500">
                    Manage materials, roll widths, pleat heights and calculation margin.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-wrap">
                <a href="{{ route('pleat.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Calculator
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
            <div class="grid gap-6 p-5 sm:p-8 lg:grid-cols-2 lg:items-center">
                <div>
                    <div class="inline-flex rounded-full border border-white/10 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-slate-300">
                        System setup
                    </div>

                    <h1 class="mt-5 text-2xl font-black tracking-tight text-white sm:text-4xl">
                        Configure production calculation data
                    </h1>

                    <p class="mt-4 max-w-3xl text-sm leading-6 text-slate-300 sm:text-base sm:leading-7">
                        Keep core calculation values controlled: material types, available roll widths,
                        pleat height settings and general margin.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-bold uppercase tracking-wide text-slate-400">
                            Materials
                        </div>
                        <div class="mt-1 text-2xl font-black text-white">
                            {{ $materials->count() }}
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-bold uppercase tracking-wide text-slate-400">
                            Roll widths
                        </div>
                        <div class="mt-1 text-2xl font-black text-white">
                            {{ $rollWidths->count() }}
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-bold uppercase tracking-wide text-slate-400">
                            Pleat settings
                        </div>
                        <div class="mt-1 text-2xl font-black text-white">
                            {{ $pleatSettings->count() }}
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-bold uppercase tracking-wide text-slate-400">
                            Margin
                        </div>
                        <div class="mt-1 text-2xl font-black text-white">
                            {{ number_format($totalMarginMm, 1, '.', ' ') }} mm
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:rounded-3xl">
            <div class="border-b border-slate-200 bg-slate-50 px-5 py-5 sm:px-6">
                <div class="flex flex-col gap-1">
                    <div class="text-xs font-black uppercase tracking-widest text-blue-700">
                        Calculation margin
                    </div>

                    <h3 class="text-xl font-black text-slate-950">
                        General material margin
                    </h3>

                    <p class="text-sm text-slate-500">
                        Additional material reserve used in production calculations.
                    </p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('settings.margin.update') }}"
                  class="grid grid-cols-1 gap-4 p-5 sm:p-6 md:grid-cols-[1fr_auto] md:items-end">
                @csrf

                <div>
                    <label class="block text-sm font-black text-slate-700">
                        Margin, mm
                    </label>

                    <input
                        type="number"
                        name="total_margin_mm"
                        min="0"
                        step="0.1"
                        value="{{ $totalMarginMm }}"
                        class="mt-2 w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                </div>

                <button class="w-full rounded-xl bg-blue-600 px-6 py-3 text-sm font-black text-white shadow-sm transition hover:bg-blue-700 md:w-auto">
                    Save margin
                </button>
            </form>
        </section>

        <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:rounded-3xl">
                <div class="border-b border-slate-200 bg-white px-5 py-5 sm:px-6">
                    <div class="text-xs font-black uppercase tracking-widest text-slate-400">
                        Materials
                    </div>

                    <h3 class="mt-1 text-xl font-black text-slate-950">
                        Material types
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Example: F5, F7, F9.
                    </p>
                </div>

                <div class="p-5 sm:p-6">
                    <form method="POST"
                          action="{{ route('settings.materials.store') }}"
                          class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_auto]">
                        @csrf

                        <input
                            type="text"
                            name="name"
                            placeholder="F7"
                            class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                        <button class="rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-blue-700">
                            Add
                        </button>
                    </form>

                    <div class="mt-5 space-y-2">
                        @forelse ($materials as $material)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="font-black text-slate-950">
                                    {{ $material->name }}
                                </div>

                                <form method="POST" action="{{ route('settings.materials.delete', $material) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-black text-red-700 transition hover:bg-red-50"
                                            onclick="return confirm('Delete this material?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center text-sm text-slate-500">
                                No materials added yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:rounded-3xl">
                <div class="border-b border-slate-200 bg-white px-5 py-5 sm:px-6">
                    <div class="text-xs font-black uppercase tracking-widest text-slate-400">
                        Roll widths
                    </div>

                    <h3 class="mt-1 text-xl font-black text-slate-950">
                        Available roll widths
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Roll width values used in calculations.
                    </p>
                </div>

                <div class="p-5 sm:p-6">
                    <form method="POST"
                          action="{{ route('settings.roll-widths.store') }}"
                          class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_auto]">
                        @csrf

                        <input
                            type="number"
                            name="width_mm"
                            placeholder="606"
                            min="1"
                            class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                        <button class="rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-blue-700">
                            Add
                        </button>
                    </form>

                    <div class="mt-5 space-y-2">
                        @forelse ($rollWidths as $rollWidth)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="font-black text-slate-950">
                                    {{ $rollWidth->width_mm }} mm
                                </div>

                                <form method="POST" action="{{ route('settings.roll-widths.delete', $rollWidth) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-black text-red-700 transition hover:bg-red-50"
                                            onclick="return confirm('Delete this roll width?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center text-sm text-slate-500">
                                No roll widths added yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm sm:rounded-3xl">
                <div class="border-b border-slate-200 bg-white px-5 py-5 sm:px-6">
                    <div class="text-xs font-black uppercase tracking-widest text-slate-400">
                        Pleat settings
                    </div>

                    <h3 class="mt-1 text-xl font-black text-slate-950">
                        Pleat height and step
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Height and step values for pleated filters.
                    </p>
                </div>

                <div class="p-5 sm:p-6">
                    <form method="POST"
                          action="{{ route('settings.pleat-settings.store') }}"
                          class="space-y-3">
                        @csrf

                        <input
                            type="number"
                            name="height_mm"
                            placeholder="Height, for example 45"
                            min="1"
                            class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                        <input
                            type="number"
                            name="step_mm"
                            placeholder="Step, for example 5.30"
                            min="0.01"
                            step="0.01"
                            class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >

                        <button class="w-full rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-blue-700">
                            Add pleat setting
                        </button>
                    </form>

                    <div class="mt-5 space-y-2">
                        @forelse ($pleatSettings as $setting)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-xs font-bold uppercase text-slate-400">
                                            Height / Step
                                        </div>

                                        <div class="mt-1 font-black text-slate-950">
                                            {{ $setting->height_mm }} mm / {{ $setting->step_mm }} mm
                                        </div>
                                    </div>

                                    <form method="POST" action="{{ route('settings.pleat-settings.delete', $setting) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button class="rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-black text-red-700 transition hover:bg-red-50"
                                                onclick="return confirm('Delete this pleat setting?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center text-sm text-slate-500">
                                No pleat settings added yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </section>

    </div>
</x-app-layout>
