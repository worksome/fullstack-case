<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Freelancer;
use App\Models\CompanyFreelancer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TrustedContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Create a test company
        $company = Company::firstOrCreate([
            'name' => 'Worksome Test Company',
            'currency' => 'USD',
            'market' => 'US'
        ]);

        // Available skill sets for freelancers
        $availableSkills = [
            ['PHP', 'Laravel', 'MySQL'],
            ['JavaScript', 'Vue.js', 'Node.js'],
            ['Python', 'Django', 'PostgreSQL'],
            ['React', 'TypeScript', 'GraphQL'],
            ['Data', 'reporting', 'powerbi'],
            ['Communication', 'Data Analyst', 'Excel'],
            ['Excel', 'Data', 'Communication'],
            ['UI/UX', 'Figma', 'Adobe XD'],
            ['Project Management', 'Scrum', 'Agile'],
            ['Marketing', 'SEO', 'Content Writing'],
            ['DevOps', 'AWS', 'Docker'],
            ['Mobile', 'iOS', 'Swift'],
            ['Android', 'Kotlin', 'Java'],
            ['Salesforce', 'CRM', 'Integration'],
            ['Blockchain', 'Solidity', 'Web3'],
        ];

        $currencies = ['USD', 'EUR', 'GBP', 'DKK', 'SEK'];
        $markets = ['US', 'EU', 'UK', 'DK', 'SE'];

        // Create 15 freelancers with Faker data
        for ($i = 0; $i < 15; $i++) {
            $hasLocation = $faker->boolean(70); // 70% chance of having location
            $hasSkills = $faker->boolean(80); // 80% chance of having skills
            
            $freelancer = Freelancer::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'currency' => $faker->randomElement($currencies),
                'market' => $faker->randomElement($markets),
                'country' => $hasLocation ? $faker->country : null,
                'city' => $hasLocation ? $faker->city : null,
            ]);

            // Select random skills for this freelancer
            $skills = [];
            if ($hasSkills) {
                $skillSet = $faker->randomElement($availableSkills);
                // Take 2-4 skills from the skill set
                $numSkills = $faker->numberBetween(2, min(4, count($skillSet)));
                $skills = $faker->randomElements($skillSet, $numSkills);
            }

            // Create the company-freelancer relationship with skills
            CompanyFreelancer::create([
                'company_id' => $company->id,
                'freelancer_id' => $freelancer->id,
                'skills' => $skills,
            ]);
        }
    }
}
