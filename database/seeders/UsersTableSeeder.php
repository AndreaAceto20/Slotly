<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    public function run(Faker $faker): void
    {
        $admin = new User();
        $admin->name = 'Admin';
        $admin->email = 'admin@slotly.test';
        $admin->password = 'password';
        $admin->role = UserRole::Admin;
        $admin->email_verified_at = now();
        $admin->save();

        $businesses = [
            ['Marco Bianchi', 'Barber Shop Marco'],
            ['Laura Verdi', 'Verdi Physio Studio'],
            ['Giulia Neri', 'Giulia Beauty Salon'],
            ['Paolo Rossi', 'PT Paolo Rossi'],
        ];


        foreach ($businesses as $i => [$name, $business]) {
            $professional = new User();
            $professional->name = $name;
            $professional->email = $i === 0 ? 'pro@slotly.test' : Str::slug($name, '.') . '@slotly.test';
            $professional->password = 'password';
            $professional->role = UserRole::Professional;
            $professional->slug = Str::slug($name);
            $professional->business_name = $business;
            $professional->bio = $faker->sentence(12);
            $professional->phone = $faker->phoneNumber();
            $professional->email_verified_at = now();
            $professional->save();
        }

        for ($i = 0; $i < 15; $i++) {
            $client = new User();
            $client->name = $faker->name();
            $client->email = $faker->unique()->safeEmail();
            $client->password = 'password';
            $client->role = UserRole::Client;
            $client->phone = $faker->phoneNumber();
            $client->email_verified_at = now();
            $client->save();
        }
    }
}
