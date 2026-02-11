<?php

namespace Database\Factories;

use App\Models\ApplicantData;
use App\Models\JobTitle;
use App\Models\JobVacancy;
use App\Models\HiringManager;
use App\Models\DepartmentDivision;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicantDataFactory extends Factory
{
    protected $model = ApplicantData::class;

    public function definition(): array
    {

        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();
        // return [
        //     'job_title_id' => JobTitle::inRandomOrder()->first()->id ?? 1,
        //     'department_id' => DepartmentDivision::inRandomOrder()->first()->id ?? 1,
        //     'hiring_manager_id' => HiringManager::inRandomOrder()->first()->id ?? 1,
        //     'date_opened' => $this->faker->dateTimeBetween($startOfYear, $endOfYear)->format('Y-m-d'),
        //     'remarks' => $this->faker->optional()->paragraph(),
        //     'active_status' => true,
        //     'deleted_status' => false,
        //     'encoded_by_id' => User::inRandomOrder()->first()->id ?? 4,
        // ];

        return [
            // 'job_vacancy_id' => JobVacancy::inRandomOrder()->first()->id ?? 1,
            'remarks' => $this->faker->paragraph(),
            'active_status' => true,
            'deleted_status' => false,
            'encoded_by_id' => User::inRandomOrder()->first()->id ?? 2,
        ];
    }
}
