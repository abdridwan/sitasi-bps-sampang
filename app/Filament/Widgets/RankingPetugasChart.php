<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RankingPetugasChart extends ChartWidget
{
    protected static string $view = 'filament.widgets.peringkat-petugas-chart';

    // title
    protected static ?string $heading = 'Peringkat Petugas';

    // sort
    protected static ?int $sort = 0;

    // full width
    protected int | string | array $columnSpan = 'full';

    // filter
    public string $petugasFilter = '';
    public string $bulanFilter = '';

    // button full screen
    public bool $openTable = false;

    public int $page = 1;
    public int $perPage = 5;

    public function gotoPage(int $page): void
    {
        $this->page = max(1, $page);
    }

    public function previousPage(): void
    {
        $this->gotoPage($this->page - 1);
    }

    public function nextPage(): void
    {
        $this->gotoPage($this->page + 1);
    }

    public function getPaginatedRanking(): LengthAwarePaginator
    {
        $ranked = $this->getAllRanking(); // 'rank' sudah dihitung 1..N
        $total = $ranked->count();
        $lastPage = max(1, (int) ceil($total / $this->perPage));
        $currentPage = min(max(1, $this->page), $lastPage);

        $items = $ranked->forPage($currentPage, $this->perPage)->values();

        return new LengthAwarePaginator(
            items: $items,
            total: $total,
            perPage: $this->perPage,
            currentPage: $currentPage
        );
    }

    public function toggleTable(): void
    {
        $this->openTable = ! $this->openTable;
    }

    public function getMonthList(): array
    {
        $months = DB::table('queue_ratings')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym")
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('ym')
            ->pluck('ym');

        // 1 => januari, 2 => februari, dst
        $month = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $result = [];

        foreach ($months as $ym) {
            if (! $ym) {
                continue;
            }

            // -01 sebagai pembantu supaya parameter strtotime valid
            $timestamp = strtotime($ym . '-01');

            // parameter 'n' untuk mengambil nomor bulan tanpa nol di depan
            // parameter 'F' untuk mengambil string bulan dalam bahasa inggris (jika kondisi sebelumnya tidak ada)
            // parameter 'Y' untuk mengambil tahun
            $result[$ym] = $timestamp ? ($month[(int) date('n', $timestamp)] ?? date('F', $timestamp)) . ' ' . date('Y', $timestamp) : $ym;
        }

        return $result;
    }

    public function getLabelLayanan(): string
    {
        return $this->petugasFilter !== '' ? $this->petugasFilter : 'Semua Layanan';
    }

    public function getLabelPeriode(): string
    {
        // menggabungkan list bulan dengan 'semua bulan'
        $listBulan = ['' => 'Semua Bulan'] + $this->getMonthList();

        return $listBulan[$this->bulanFilter] ?? 'Semua Bulan';
    }

    public function getAllRanking(): Collection
    {
        return $this->getRankingQuery()
            ->get() // mengembalikan Collection 
            ->values() // reset key / re-index 0,1,2,dst
            ->map(function ($row, $index) {
                return [
                    'rank' => $index + 1,
                    'nama_petugas' => $row->nama_petugas,
                    'rata_rating' => round((float) $row->rata_rating, 2),
                    'total_pelayanan' => (int) $row->total_pelayanan
                ];
            });
    }
    
    public function getTopThreeBars(): array
    {
        $colors = [
            ['fill' => '#10b981', 'badge_bg' => 'bg-emerald-100 text-emerald-700'],
            ['fill' => '#3b82f6', 'badge_bg' => 'bg-blue-100 text-blue-700'],
            ['fill' => '#f59e0b', 'badge_bg' => 'bg-amber-100 text-amber-700'],
        ];

        return $this->getRankingQuery()
            ->limit(3) // limit 3 
            ->get()
            ->values()
            ->map(function ($row, $index) use ($colors) {
                $rating = round((float) $row->rata_rating, 2);
                $percent = max(0, min(100, ($rating / 5) * 100));

                return [
                    'rank' => $index + 1,
                    'nama_petugas' => $row->nama_petugas,
                    'rata_rating' => $rating,
                    'total_pelayanan' => (int) $row->total_pelayanan,
                    'percent' => $percent,
                    'color' => $colors[$index]['fill'] ?? '#10b981',
                ];
            })
            ->all(); // array
    }

    protected function getRankingQuery(): Builder
    {
        $query = DB::table('pst_officers')
            ->leftJoin('queue_ratings', 'queue_ratings.pst_officer_id', '=', 'pst_officers.id')
            ->leftJoin('guest_books', 'guest_books.petugas', '=', 'pst_officers.name')
            ->selectRaw('
                pst_officers.id,
                pst_officers.name as nama_petugas,
                AVG(queue_ratings.rating) as rata_rating,
                COUNT(DISTINCT guest_books.id) as total_pelayanan
            ');

        // cek filter petugas
        if ($this->petugasFilter !== '') {
            $query->where('guest_books.keperluan', $this->petugasFilter);
        }

        // cek filter bulan
        if ($this->bulanFilter !== '' && preg_match('/^\d{4}-\d{2}$/', $this->bulanFilter)) {
            // split tahun dan bulan
            [$yr, $mnth] = explode('-', $this->bulanFilter); 

            $query->whereYear('guest_books.created_at', (int) $yr)
                ->whereMonth('guest_books.created_at', (int) $mnth);
        }

        return $query
            ->groupBy('pst_officers.id', 'pst_officers.name', 'pst_officers.no_urut')
            ->orderByDesc('rata_rating')
            ->orderByDesc('total_pelayanan')
            ->orderBy('pst_officers.no_urut');
    }

    protected function getData(): array
    {
        return [];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
