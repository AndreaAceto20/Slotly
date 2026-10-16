<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Availability;
use App\Models\User;
use Illuminate\Database\Seeder;

class AvailabilitiesTableSeeder extends Seeder
{
    public function run(): void
    {
        $professionals = User::where('role', UserRole::Professional)->get();

        foreach ($professionals as $i => $professional) {
            $days = [1, 2, 3, 4, 5];

            // so that first professional also works on Saturday morning
            if ($i === 0) {
                $days[] = 6;
            }

            foreach ($days as $day) {
                foreach ([['09:00', '13:00'], ['15:00', '19:00']] as [$start, $end]) {
                    //if it's saturday in the afternoon skip adding 
                    if ($day === 6 && $start === '15:00') {
                        continue;
                    }

                    $newAvailability = new Availability();
                    $newAvailability->user_id = $professional->id;
                    $newAvailability->day_of_week = $day;
                    $newAvailability->start_time = $start;
                    $newAvailability->end_time = $end;
                    $newAvailability->save();
                }
            }
        }
    }
}
