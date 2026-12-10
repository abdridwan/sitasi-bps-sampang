@php
    $monthList = $this->getMonthList();
    $allRanking = $this->getAllRanking();
    $topBars = $this->getTopThreeBars();
    $paginator = $this->getPaginatedRanking();
@endphp

<x-filament-widgets::widget>
    <x-filament::section>
        {{-- Header --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between mb-5">
            <div class="space-y-2">
                <h2 class="text-base font-semibold leading-6 text-gray-950 dark:text-white">
                    Top 3 Petugas 
                </h2>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs text-gray-500 dark:text-gray-400">Periode:</span>
                    {{-- filter bulan --}}
                    <select
                        wire:model.live="bulanFilter"
                        class="rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-xs font-medium text-gray-950 dark:text-white py-1 ps-2.5 pe-7 shadow-xs focus:border-primary-500 focus:ring-primary-500"
                    >
                        <option value="">Semua Bulan</option>
                        @foreach ($monthList as $ym => $label)
                            <option value="{{ $ym }}">{{ $label }}</option>
                        @endforeach
                    </select>

                    {{-- filter layanan --}}
                    <select
                        wire:model.live="petugasFilter"
                        class="rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-xs font-medium text-gray-950 dark:text-white py-1.5 ps-2.5 pe-7 shadow-xs focus:border-primary-500 focus:ring-primary-500"
                    >
                        <option value="">Semua Layanan</option>
                        <option value="PST">PST</option>
                        <option value="NON PST">NON PST</option>
                    </select>

                    {{-- full screen button --}}
                    <button
                        type="button"
                        wire:click="toggleTable"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-primary-600 px-2.5 py-1 text-xs font-semibold text-white shadow-xs hover:bg-primary-500 transition cursor-pointer"
                    >
                        <x-heroicon-m-arrows-pointing-out class="w-3.5 h-3.5" />
                        <span>{{ $openTable ? 'Tutup Ranking' : 'Full Screen' }}</span>
                    </button>
                </div>
            </div>
        </div>

        @if (! $openTable)
            {{-- Bar Chart Top 3 --}}
            @if (count($topBars) === 0)
                <div class="py-12 text-center text-sm text-gray-400">
                    Belum ada data rating pada filter ini.
                </div>
            @else
                <div class="w-full pt-2 pb-1">
                    <div class="relative h-64 w-full border-b border-gray-200 dark:border-gray-700 px-4 sm:px-10">
                        {{-- Garis grid horizontal skala 0 - 5 --}}
                        <div class="pointer-events-none absolute inset-0 flex flex-col justify-between text-[11px] text-gray-400">
                            @foreach ([5, 4, 3, 2, 1, 0] as $tick)
                                <div class="flex items-center gap-2 w-full">
                                    <span class="w-6 text-right shrink-0">{{ number_format($tick, 1, ',', '.') }}</span>
                                    <div class="flex-1 border-t border-dashed border-gray-200 dark:border-gray-800"></div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Batang Bar Chart --}}
                        <div class="relative z-10 flex h-full items-end justify-around gap-4 sm:gap-10 pl-8">
                            @foreach ($topBars as $bar)
                                <div class="flex flex-col items-center justify-end h-full flex-1 max-w-[180px]">
                                    <span class="mb-1 text-xs font-semibold text-gray-700 dark:text-gray-200">
                                        {{ number_format($bar['rata_rating'], 2) }}
                                    </span>
                                    <div
                                        class="w-full rounded-t-md transition-all duration-300"
                                        style="height: {{ $bar['percent'] }}%; background-color: {{ $bar['color'] }}; min-height: {{ $bar['rata_rating'] > 0 ? '6px' : '0px' }};"
                                        title="#{{ $bar['rank'] }} {{ $bar['nama_petugas'] }} - Rata-Rata Rating: {{ number_format($bar['rata_rating'], 2) }}"
                                    ></div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Label Sumbu X --}}
                    <div class="mt-2.5 flex items-center justify-around gap-4 sm:gap-10 pl-8 px-4 sm:px-10">
                        @foreach ($topBars as $bar)
                            <div class="flex-1 max-w-[180px] text-center text-xs font-medium text-gray-600 dark:text-gray-300 truncate">
                                #{{ $bar['rank'] }} {{ $bar['nama_petugas'] }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            {{-- Tabel Ranking Keseluruhan Petugas --}}
            <div class="w-full rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 sm:p-5">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between border-b border-gray-100 dark:border-gray-800 pb-3 mb-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                            Ranking Keseluruhan Petugas
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Layanan: <strong>{{ $this->getLabelLayanan() }}</strong> &bull;
                            Periode: <strong>{{ $this->getLabelPeriode() }}</strong>
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="toggleTable"
                        class="inline-flex items-center rounded-lg border border-gray-300 dark:border-gray-700 px-2.5 py-1 text-xs font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 dark:text-gray-400">
                                <th class="py-2.5 pr-3">Rank</th>
                                <th class="py-2.5 px-3">Petugas</th>
                                <th class="py-2.5 px-3 text-right">Rating</th>
                                <th class="py-2.5 pl-3 text-right">Total Pelayanan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($paginator as $row)
                                @php
                                    $rank = $row['rank'];
                                    $badgeClass = match ($rank) {
                                        1 => 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 font-semibold',
                                        2 => 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-semibold',
                                        3 => 'bg-orange-100 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300 font-semibold',
                                        default => 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-medium',
                                    };
                                @endphp
                                <tr>
                                    <td class="py-3 pr-3">
                                        <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs {{ $badgeClass }}">
                                            #{{ $rank }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-medium text-gray-900 dark:text-white">
                                        {{ $row['nama_petugas'] }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-semibold text-orange-500 dark:text-orange-400">
                                        {{ number_format($row['rata_rating'], 2) }}
                                    </td>
                                    <td class="py-3 pl-3 text-right text-gray-500 dark:text-gray-400">
                                        {{ $row['total_pelayanan'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-400">
                                        Belum ada data rating pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($paginator->hasPages())
                <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between text-xs text-gray-500 dark:text-gray-400">
                    <span>
                        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
                        (Halaman {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }})
                    </span>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            wire:click="previousPage"
                            wire:loading.attr="disabled"
                            @disabled($paginator->onFirstPage())
                            class="rounded-lg border border-gray-300 dark:border-gray-700 px-3 py-1.5 font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer"
                        >
                            Sebelumnya
                        </button>

                        <button
                            type="button"
                            wire:click="nextPage"
                            wire:loading.attr="disabled"
                            @disabled(! $paginator->hasMorePages())
                            class="rounded-lg border border-gray-300 dark:border-gray-700 px-3 py-1.5 font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer"
                        >
                            Berikutnya
                        </button>
                    </div>
                </div>
            @endif
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
