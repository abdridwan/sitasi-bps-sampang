<?php 

namespace App\Services;

use App\Models\PstOfficer;
use Carbon\Carbon;

class JadwalPetugasService
{
    public static function getJadwalHariIni(): array
    {
        $petugasAll = PstOfficer::orderBy('no_urut', 'asc')->orderBy('id', 'asc')->get();
        $petugasPst = $petugasAll->where('jenis', 'pst')->values();
        $totalPetugas = $petugasPst->count();

        $petugasHariIni = null;
        $namaHariIni = Carbon::now()->locale('id')->dayName; // senin, selesa, rabu, dst

        if ($totalPetugas > 0) {
            $currentWeek = Carbon::now()->weekOfYear;
            $workDay = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

            foreach ($workDay as $index => $day) {
                if (strtolower($day) === strtolower($namaHariIni)) {
                    $petugasIndex = (($currentWeek - 1) * 5 + $index) % $totalPetugas;
                    $petugasHariIni = $petugasPst->get($petugasIndex);
                    break;
                }
            }
        }

        return [
            'petugasHariIni' => $petugasHariIni,
            'namaHariIni' => $namaHariIni
        ];
    }
}