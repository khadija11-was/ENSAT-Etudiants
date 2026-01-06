<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Etudiant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        // create an admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        // create 10 student users and corresponding etudiants
        User::factory(10)->create()->each(function (User $user) use ($faker) {
            $user->role = 'etudiant';
            $user->password = bcrypt('password');
            $user->save();

            Etudiant::create([
                'cne' => strtoupper(Str::random(8)),
                'nom' => $faker->lastName(),
                'prenom' => $faker->firstName(),
                'filiere' => $faker->randomElement(['Informatique','Maths','Physique','Chimie']),
                'user_id' => $user->id,
            ]);
        });
    }
}
