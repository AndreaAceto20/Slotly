<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Database\Seeder;

class BookingsTableSeeder extends Seeder
{
    public function run(Faker $faker): void
    {
        $professionals = User::where('role', UserRole::Professional)->get();
        $clients = User::where('role', UserRole::Client)->get();
        $hours = [9, 10, 11, 12, 15, 16, 17, 18];
        $used = [];

        foreach ($professionals as $professional) {
            $services = $professional->services;
            $created = 0;

            while ($created < 8) {
                $day = now()->addDays(rand(-20, 14))->startOfDay();

                if ($day->isWeekend()) {
                    continue;
                }

                $hour = $faker->randomElement($hours);

                //identifier for the $used[] list
                $key = $professional->id . '-' . $day->toDateString() . '-' . $hour;

                //if the key already exists skip adding it
                if (isset($used[$key])) {
                    continue;
                }
                $used[$key] = true;

                $service = $services->random();
                $start = $day->copy()->setTime($hour, 0);

                if ($start->isPast()) {
                    $status = rand(1, 5) === 1 ? BookingStatus::Cancelled : BookingStatus::Completed;
                } else {
                    $status = rand(1, 4) === 1 ? BookingStatus::Pending : BookingStatus::Confirmed;
                }

                $newBooking = new Booking();
                $newBooking->service_id = $service->id;
                $newBooking->professional_id = $professional->id;
                $newBooking->client_id = $clients->random()->id;
                $newBooking->starts_at = $start;
                $newBooking->ends_at = $start->copy()->addMinutes($service->duration_minutes);
                $newBooking->status = $status;
                $newBooking->notes = rand(1, 3) === 1 ? $faker->sentence() : null;

                if ($status === BookingStatus::Cancelled) {
                    $newBooking->cancelled_at = $start->copy()->subDays(2);
                }

                $newBooking->save();
                $created++;
            }
        }
    }
}
