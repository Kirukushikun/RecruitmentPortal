<?php

namespace Database\Factories;

use App\Models\Candidates;
use App\Models\ApplicantData;
use App\Models\RecruitmentStages;
use App\Models\RecruitmentStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;

class CandidatesFactory extends Factory
{
    protected $model = Candidates::class;

    public function definition(): array
    {
        $json = Storage::get('psgc/barangays.json');
        $barangays = json_decode($json, true);

        $random = $barangays[array_rand($barangays)];

        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();

        return [
            'applicant_data_id' => ApplicantData::factory(),
            'last_name' => $this->faker->lastName,
            'first_name' => $this->faker->firstName,
            'middle_name' => $this->faker->optional()->firstName,
            'suffix' => $this->faker->optional()->suffix,
            'email' => $this->faker->safeEmail,
            'phone_number' => $this->faker->phoneNumber,
            'date_of_birth' => $this->faker->date(),
            'sex' => $this->faker->randomElement(['Male', 'Female']),
            'marital_status' => $this->faker->randomElement(['Single', 'Married']),
            'citizenship' => 'Filipino',
            'educational_attainment' => 'Bachelor’s Degree',
            'programme' => $this->faker->optional()->word,
            'school' => $this->faker->optional()->company,
            'region' => $random['regionCode'],
            'province' => $random['provinceCode'],
            'city' => $random['cityCode'] == 0 ? $random['municipalityCode'] : $random['cityCode'],
            'barangay' => $random['code'],
            'street_address' => $this->faker->streetAddress,
            'zip_code' => $this->faker->postcode,
            'employment_status' => $this->faker->optional()->randomElement(['Employed', 'Unemployed']),
            'application_date' => $this->faker->dateTimeBetween($startOfYear, $endOfYear)->format('Y-m-d'),
            'recruitment_stage_id' => null,
            'recruitment_status_id' => RecruitmentStatus::inRandomOrder()->first()->id ?? 1,
            'date_hired' => $this->faker->dateTimeBetween($startOfYear, $endOfYear)->format('Y-m-d'),
            'remarks' => $this->faker->optional()->paragraph(),
            'active_status' => true,
            'deleted_status' => false,
            'encoded_by_id' => User::inRandomOrder()->first()->id ?? 2,
        ];
    }
}
