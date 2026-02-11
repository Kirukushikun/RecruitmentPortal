<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ApplicantData;
use App\Models\JobVacancy;
use App\Models\RecruitmentStages;
use App\Models\RecruitmentStatus;
use App\Models\JobTitle;
use App\Models\HiringManager;
use App\Models\DepartmentDivision;
use App\Models\JobVacancyTrackerStatus;
use App\Models\Location;
use App\Models\User;

class JobVacancyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $startOfYear = now()->startOfYear();
        $endOfYear = now()->endOfYear();
        return [
            // 'job_title_id' => JobTitle::inRandomOrder()->first()->id ?? 1,
            'department_id' => DepartmentDivision::inRandomOrder()->first()->id ?? 1,
            'hiring_manager_id' => HiringManager::inRandomOrder()->first()->id ?? 1,
            'location_id' => Location::inRandomOrder()->first()->id ?? 1,
            // 'hiring_manager_id' => HiringManager::factory(),
            'date_opened' => $this->faker->dateTimeBetween($startOfYear, now())->format('Y-m-d'),
            'target_fill_date' => $this->faker->dateTimeBetween($startOfYear, $endOfYear)->format('Y-m-d'),
            'deadline' => $this->faker->optional()->date(),
            'job_type' => $this->faker->randomElement(['Full-time', 'Part-time', 'Contract']),
            'job_level' => $this->faker->randomElement(['Entry', 'Mid', 'Senior']),
            'salary' => $this->faker->randomNumber(5),
            'date_closed' => $this->faker->dateTimeBetween($startOfYear, $endOfYear)->format('Y-m-d'),
            'days_open' => $this->faker->numberBetween(1, 90),
            'tracker_status_id' => 7,//JobVacancyTrackerStatus::inRandomOrder()->first()->id ?? 1,
            'remarks' => $this->faker->paragraph(),
            'urgent' => $this->faker->boolean(),
            'hiring_multiple_candidates' => $this->faker->boolean(),
            'active_status' => true,
            'deleted_status' => false,
            'encoded_by_id' => User::inRandomOrder()->first()->id ?? 2,
        ];
    }
}
