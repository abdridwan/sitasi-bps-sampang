@props([
    'ratings',
    'title' => 'Penilaian Layanan Petugas',
    'subtitle' => 'Ulasan dan masukan dari pengunjung Pelayanan Statistik Terpadu',
    'showHeader' => true,
])

<section class="w-full cursor-pointer">
    @if ($showHeader)
        <div class="mb-6 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-2xl">
                    {{ $title }}
                </h2>
                @if ($subtitle)
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            @if (method_exists($ratings, 'total'))
                <span class="inline-flex w-fit items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                    Total {{ number_format($ratings->total(), 0, ',', '.') }} ulasan
                </span>
            @endif
        </div>
    @endif

    @if ($ratings->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center dark:border-gray-700 dark:bg-gray-900">
            <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                Belum ada penilaian layanan
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Penilaian dari pengunjung akan muncul di sini setelah layanan selesai.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($ratings as $item)
                @php
                    $score = max(0, min(5, (int) ($item->rating ?? 0)));
                    $officerName = $item->pstOfficer?->name ?? 'Petugas PST';
                    $officerPhoto = $item->pstOfficer?->foto_url ?? null;
                    $guestName = $item->guestBook?->name ?? 'Pengunjung';
                    $guestInstansi = $item->guestBook?->instansi ?? null;
                    $keperluan = strtoupper((string) ($item->keperluan ?? $item->guestBook?->keperluan ?? ''));
                    $isPst = $keperluan === 'PST';
                @endphp

                <article class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md dark:border-gray-800 dark:bg-gray-900 dark:hover:border-emerald-700">
                    <div>
                        {{-- Baris Atas: Bintang, Skor, dan Keperluan --}}
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <div class="flex items-center space-x-0.5" aria-label="Rating {{ $score }} dari 5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg
                                            class="h-4 w-4 shrink-0 fill-current {{ $i <= $score ? 'text-amber-400' : 'text-gray-300 dark:text-gray-700' }}"
                                            viewBox="0 0 20 20"
                                        >
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-xs font-bold text-gray-800 dark:text-gray-200">
                                    {{ number_format($score, 1) }}
                                </span>
                            </div>

                            @if (filled($keperluan))
                                <span class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $isPst ? 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'border-sky-200 bg-sky-50 text-sky-700 dark:border-sky-800 dark:bg-sky-950 dark:text-sky-300' }}">
                                    {{ $keperluan }}
                                </span>
                            @endif
                        </div>

                        {{-- Komentar --}}
                        <div class="mt-3.5 min-h-[3rem]">
                            @if (filled($item->comment))
                                <p class="text-sm leading-relaxed text-gray-700 dark:text-gray-300">
                                    “{{ trim($item->comment) }}”
                                </p>
                            @else
                                <p class="text-sm italic text-gray-400 dark:text-gray-500">
                                    Tidak ada komentar tambahan.
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Bagian Bawah: Pengunjung, Waktu, dan Petugas --}}
                    <div class="mt-4 space-y-3 border-t border-gray-100 pt-3 dark:border-gray-800">
                        <div class="flex items-center justify-between gap-2 text-xs text-gray-500 dark:text-gray-400">
                            <div class="min-w-0 truncate">
                                <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $guestName }}</span>
                                @if (filled($guestInstansi))
                                    <span>• {{ $guestInstansi }}</span>
                                @endif
                            </div>
                            <span class="shrink-0 text-xs text-gray-400 dark:text-gray-500">
                                {{ $item->created_at?->diffForHumans() }}
                            </span>
                        </div>

                        <div class="flex items-center gap-3 rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 transition duration-150 group-hover:bg-emerald-50/50 dark:border-gray-800 dark:bg-gray-800/70">
                            @if ($officerPhoto)
                                <img
                                    src="{{ $officerPhoto }}"
                                    alt="{{ $officerName }}"
                                    class="h-8 w-8 shrink-0 rounded-full object-cover ring-1 ring-gray-200 dark:ring-gray-700"
                                >
                            @else
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700 dark:bg-emerald-900 dark:text-emerald-200">
                                    {{ mb_strtoupper(mb_substr($officerName, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <p class="text-[11px] font-medium text-gray-400 dark:text-gray-500">
                                    Petugas Layanan
                                </p>
                                <p class="truncate text-xs font-bold text-gray-900 dark:text-white">
                                    {{ $officerName }}
                                </p>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if (method_exists($ratings, 'hasPages') && $ratings->hasPages())
            <div class="mt-6">
                {{ $ratings->links() }}
            </div>
        @endif
    @endif
</section>