<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\TimeOff;
use App\Models\User;
use Illuminate\Database\Seeder;

class TimeOffsTableSeeder extends Seeder
{
    public function run(): void
    {
        $professionals = User::where('role', UserRole::Professional)->get();

        foreach ($professionals as $professional) {
            $start = now()->addDays(rand(20, 40))->startOfDay();

            $newTimeOff = new TimeOff();
            $newTimeOff->user_id = $professional->id;
            $newTimeOff->starts_at = $start;
            $newTimeOff->ends_at = $start->copy()->addDays(5)->endOfDay();
            $newTimeOff->reason = 'Holiday';
            $newTimeOff->save();
        }
    }
}
