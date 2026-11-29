<x-filament-panels::page>
    @php
        $totalCount = method_exists($ratings, 'total') ? $ratings->total() : $ratings->count();
        $pageAvg = $ratings->isNotEmpty() ? round($ratings->avg('rating'), 2) : 0;
    @endphp

    <div class="space-y-6">
        {{-- Ringkasan Singkat --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition duration-200 hover:border-emerald-300 hover:shadow-md dark:border-gray-800 dark:bg-gray-900 dark:hover:border-emerald-700">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Total Penilaian Masuk
                </p>
                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($totalCount, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition duration-200 hover:border-amber-300 hover:shadow-md dark:border-gray-800 dark:bg-gray-900 dark:hover:border-amber-700">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Rata-rata Halaman Ini
                </p>
                <p class="mt-1 text-2xl font-bold text-amber-500">
                    {{ number_format($pageAvg, 2) }}
                    <span class="text-sm font-medium text-gray-400 dark:text-gray-500">/ 5.00</span>
                </p>
            </div>
        </div>

        {{-- Daftar Card Rating Petugas --}}
        <x-queue-rating-card
            :ratings="$ratings"
            :showHeader="false"
        />
    </div>
</x-filament-panels::page>