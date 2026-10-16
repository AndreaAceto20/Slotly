<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServicesTableSeeder extends Seeder
{
    public function run(): void
    {
        // list with [name, duration in minutes, price in cents]
        $catalog = [
            'marco-bianchi' => [
                ['Haircut', 30, 2500],
                ['Beard trim', 20, 1500],
                ['Haircut + beard', 45, 3800],
            ],
            'laura-verdi' => [
                ['Initial consultation', 60, 6000],
                ['Physiotherapy session', 45, 5000],
                ['Back massage', 30, 4000],
            ],
            'giulia-neri' => [
                ['Manicure', 45, 3000],
                ['Facial treatment', 60, 5500],
                ['Hair coloring', 60, 7000],
            ],
            'paolo-rossi' => [
                ['Personal training', 60, 4500],
                ['Fitness assessment', 30, 3000],
                ['Stretching session', 45, 3500],
            ],
        ];

        foreach ($catalog as $slug => $services) {
            $professional = User::where('slug', $slug)->first();

            foreach ($services as [$name, $duration, $price]) {
                $newService = new Service();
                $newService->user_id = $professional->id;
                $newService->name = $name;
                $newService->description = $name . ' with ' . $professional->business_name . '.';
                $newService->duration_minutes = $duration;
                $newService->price_cents = $price;
                $newService->deposit_cents = (int) round($price * 0.2);
                $newService->is_active = true;
                $newService->save();
            }
        }
    }
}
