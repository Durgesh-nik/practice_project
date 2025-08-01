<?php

namespace Modules\Leads\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Leads\Models\Lead;
use Faker\Factory as Faker;

class LeadsDatabaseSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        // $this->call([]);
         for ($i = 0; $i < 10; $i++) {
            Lead::create([
                'name' => $faker->company,
                'contact_person' => $faker->name,
                'contact_person_role' => $faker->jobTitle,
                'email' => $faker->unique()->safeEmail,
                'phone' => substr($faker->phoneNumber, 0, 16),
                'secondary_phone' => [substr($faker->phoneNumber, 0, 16)],
                'address' => $faker->address,
            ]);
        }
    }
}
