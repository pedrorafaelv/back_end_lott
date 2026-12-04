<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelEventPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            'novato'   => [0,  false, false],
            'jugador'  => [1,  false, false],
            'avanzado' => [2,  false, false],
            'elite'    => [3,  true,  true],
            'vip'      => [5,  true,  true],
            'admin'    => [100,true,  true],
        ];
        foreach ($rates as $slug => [$pct, $create, $manage]) {
            DB::table('levels')->where('slug', $slug)->update([
                'event_commission_percent' => $pct,
                'can_create_events'        => $create,
                'can_manage_events'        => $manage,
            ]);
        }
    }
}