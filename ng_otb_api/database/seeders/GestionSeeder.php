<?php

namespace Database\Seeders;

use App\Models\Gestion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class GestionSeeder extends Seeder
{
    public function run(): void
    {
        $anio = Carbon::now()->year;

        $gestion = Gestion::updateOrCreate(
            ['nombre' => "{$anio}"],
            [
                'fecha_inicio' => Carbon::create($anio, 1, 1)->toDateString(),
                'fecha_fin' => Carbon::create($anio, 12, 31)->toDateString(),
                'estado' => true,
            ]
        );

        Gestion::where('id', '!=', $gestion->id)->update(['estado' => false]);
    }
}
