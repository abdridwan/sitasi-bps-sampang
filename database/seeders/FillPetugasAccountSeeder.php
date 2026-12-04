<?php

namespace Database\Seeders;

use App\Models\PstOfficer;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class FillPetugasAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // password default
        $defaultPassword = 'password123';

        // get petugas with user_id null
        $petugas = PstOfficer::query()
            ->whereNull('user_id')
            ->orderBy('id')
            ->get();

        foreach ($petugas as $p) {
            DB::Transaction(function () use ($p, $defaultPassword): void {
                $email = $this->generateUniqueEmail($p);

                // create user
                $user = User::create([
                    'name' => $p->name,
                    'email' => $email,
                    'password' => Hash::make($defaultPassword)
                ]);

                $user->assignRole('petugas');

                // Pakai updateQuietly agar tidak memicu hook model yang tidak diinginkan
                $p->updateQuietly([
                    'user_id' => $user->id
                ]);
            });
        }
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    private function generateUniqueEmail(PstOfficer $officer): string
    {
        $baseSlug = Str::of($officer->name ?? 'petugas')
            ->lower()
            ->ascii()
            ->replaceMatches('/[^a-z0-9]+/', '.')
            ->trim('.');

        if ($baseSlug === '') {
            $baseSlug = 'petugas';
        }

        $candidate = "{$baseSlug}.{$officer->id}@gmail.com";

        if (! User::where('email', $candidate)->exists()) {
            return $candidate;
        }

        return "{$baseSlug}.{$officer->id}@gmail.com";
    }
}
