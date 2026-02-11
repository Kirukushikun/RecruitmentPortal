<?php

namespace Database\Seeders;

use App\Models\RecruitmentStages;
use App\Models\RecruitmentStatus;
use App\Models\HiringManager;
use App\Models\JobVacancyTrackerStatus;
use App\Models\JobTitle;
use App\Models\JobVacancy;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use App\Models\ApplicantData;
use App\Models\Candidates;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        \App\Models\DepartmentDivision::insert([
            [
                'id' => 1,
                'department_division' => 'PURCHASING DEPARTMENT',
                'abbreviation' => 'PURCH',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:58:24',
                'updated_at' => '2023-08-06 18:58:24',
            ],
            [
                'id' => 2,
                'department_division' => 'INFORMATION TECHNOLOGY AND SERCURITY SERVICES DEPARTMENT',
                'abbreviation' => 'ITSSD',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 19:00:13',
                'updated_at' => '2023-08-06 19:00:13',
            ],
            [
                'id' => 3,
                'department_division' => 'SWINE',
                'abbreviation' => 'SWINE',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 19:00:13',
                'updated_at' => '2023-08-06 19:00:13',
            ],
            [
                'id' => 4,
                'department_division' => 'HUMAN RESOURCES DEPARTMENT',
                'abbreviation' => 'HRD',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 19:00:13',
                'updated_at' => '2023-08-06 19:00:13',
            ]
        ]);

         \App\Models\FarmLocation::insert([
            [
                'id' => 1,
                'farm_location' => 'Brookside Farms',
                'abbreviation' => 'BFC',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:37:39',
                'updated_at' => '2023-08-06 18:37:39',
            ],
            [
                'id' => 2,
                'farm_location' => 'Poultrypure Farms',
                'abbreviation' => 'PFC',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:37:56',
                'updated_at' => '2023-08-06 18:37:56',
            ],
            [
                'id' => 3,
                'farm_location' => 'Brookdale Farms',
                'abbreviation' => 'BDL',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:38:16',
                'updated_at' => '2023-08-06 18:38:16',
            ],
        ]);

         \App\Models\Location::insert([
            [
                'id' => 1,
                'location' => 'Bamban',
                'abbreviation' => 'bb',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:37:39',
                'updated_at' => '2023-08-06 18:37:39',
            ],
            [
                'id' => 2,
                'location' => 'Capas',
                'abbreviation' => 'cps',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:37:56',
                'updated_at' => '2023-08-06 18:37:56',
            ],
            [
                'id' => 3,
                'location' => 'Tarlac City',
                'abbreviation' => 'tc',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:38:16',
                'updated_at' => '2023-08-06 18:38:16',
            ],
            [
                'id' => 4,
                'location' => 'National Capital Region',
                'abbreviation' => 'NCR',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:38:16',
                'updated_at' => '2023-08-06 18:38:16',
            ],
            [
                'id' => 5,
                'location' => 'Isabela',
                'abbreviation' => 'ISBL',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => '2023-08-06 18:38:16',
                'updated_at' => '2023-08-06 18:38:16',
            ],

        ]);

         \App\Models\User::insert([
            [
                'id' => 1,
                'name' => 'Michael Adam',
                'farm_location_id' => 1,
                'department_division_id' => 1,
                'password' => NULL,
                'active_status' => 1,
                'deleted_status' => 0,
                'role' => 'superuser',
                'created_at' => '2023-07-31 14:14:33',
                'updated_at' => '2023-07-31 14:14:33',
            ],
            [
                'id' => 2,
                'name' => 'Rodgel Dantes',
                'farm_location_id' => 1,
                'department_division_id' => 1,
                'password' => NULL,
                'active_status' => 1,
                'deleted_status' => 0,
                'role' => 'superuser',
                'created_at' => '2023-08-03 22:21:40',
                'updated_at' => '2023-08-03 22:21:40',
            ],
            [
                'id' => 3,
                'name' => 'Jeffrey Montiano',
                'farm_location_id' => 1,
                'department_division_id' => 1,
                'password' => NULL,
                'active_status' => 1,
                'deleted_status' => 0,
                'role' => 'superuser',
                'created_at' => '2023-08-03 22:21:40',
                'updated_at' => '2023-08-03 22:21:40',
            ],
            [
                'id' => 61,
                'name' => 'Iverson Guno',
                'farm_location_id' => 1,
                'department_division_id' => 1,
                'password' => NULL,
                'active_status' => 1,
                'deleted_status' => 0,
                'role' => 'superuser',
                'created_at' => '2023-08-03 22:21:40',
                'updated_at' => '2023-08-03 22:21:40',
            ],
        ]);

        \App\Models\Access::insert([
            [
                'id' => 1,
                'user_id' => 1,
                'farm_location_id' => 1,
                'department_division_id' => 1,
                'access' => ',dashboard_mod,audit_mod,access_mod',
                'created_at' => '2022-08-15 13:29:50',
                'updated_at' => '2023-08-01     16:28:40',
            ],
            [
                'id' => 2,
                'user_id' => 2,
                'farm_location_id' => 1,
                'department_division_id' => 1,
                'access' => ',dash_mod,access_mod,access_set,alerttype_mod,alerttype_add,alerttype_edit,alerttype_del,approvals_mod,approvals_add,approvals_edit,approvals_del,audit_mod,cat_mod,cat_add,cat_edit,cat_del,deptdiv_mod,deptdiv_add,deptdiv_edit,deptdiv_del,farmloc_mod,farmloc_add,farmloc_edit,farmloc_del,forapprovals_mod,forapprovals_approve,forapprovals_deny,inventory_mod,inventory_add,inventory_edit,inventory_del,inventory_checkout,inventory_details,inventory_multiple,itemname_mod,itemname_add,itemname_edit,itemname_del,location_mod,location_add,location_edit,location_del,product_mod,product_add,product_edit,product_del,subcat_mod,subcat_add,subcat_edit,subcat_del,supplier_mod,supplier_add,supplier_edit,supplier_del,transtype_mod,transtype_add,transtype_edit,transtype_del,uom_mod,uom_add,uom_edit,uom_del,users_mod,users_grant,withreq_mod,withreq_add,withreq_edit,withreq_del,withser_mod,withser_add,withser_edit,withser_del,farminventory_mod,farminventory_edit,farminventory_del,farminventory_details,farminventory_add,inventory_diminish,reorder_edit,forapprovals_checkout,forapprovals_forrelease,forapprovals_intransit,forapprovals_received,forapprovals_update_mod,forapprovals_update_deny,reorder_mod,forapprovals_update_approve,rde_mod,rde_add,rde_edit,rde_del,rde_export,recstat_mod,recstat_add,recstat_edit,recstat_del,recstag_mod,recstag_add,recstag_edit,recstag_del,trastat_mod,trastat_add,trastat_edit,trastat_del,jt_mod,jt_add,jt_edit,jt_del,hman_mod,hman_add,hman_edit,hman_del,jv_mod,jv_add,jv_edit,jv_del,loc_mod,loc_add,loc_edit,loc_del',
                'created_at' => '2022-08-15 13:29:50',
                'updated_at' => '2023-08-01 16:28:20',
            ],
            [
                'id' => 3,
                'user_id' => 3,
                'farm_location_id' => 1,
                'department_division_id' => 2,
                'access' => ',dash_mod,access_mod,access_set,alerttype_mod,alerttype_add,alerttype_edit,alerttype_del,approvals_mod,approvals_add,approvals_edit,approvals_del,audit_mod,cat_mod,cat_add,cat_edit,cat_del,deptdiv_mod,deptdiv_add,deptdiv_edit,deptdiv_del,farmloc_mod,farmloc_add,farmloc_edit,farmloc_del,forapprovals_mod,forapprovals_approve,forapprovals_deny,inventory_mod,inventory_add,inventory_edit,inventory_del,inventory_checkout,inventory_details,inventory_multiple,itemname_mod,itemname_add,itemname_edit,itemname_del,location_mod,location_add,location_edit,location_del,product_mod,product_add,product_edit,product_del,subcat_mod,subcat_add,subcat_edit,subcat_del,supplier_mod,supplier_add,supplier_edit,supplier_del,transtype_mod,transtype_add,transtype_edit,transtype_del,uom_mod,uom_add,uom_edit,uom_del,users_mod,users_grant,withreq_mod,withreq_add,withreq_edit,withreq_del,withser_mod,withser_add,withser_edit,withser_del,farminventory_mod,farminventory_edit,farminventory_del,farminventory_details,farminventory_add,inventory_diminish,reorder_edit,forapprovals_checkout,forapprovals_forrelease,forapprovals_intransit,forapprovals_received,forapprovals_update_mod,forapprovals_update_deny,reorder_mod,forapprovals_update_approve',
                'created_at' => '2022-08-15 13:29:50',
                'updated_at' => '2023-08-01 16:28:20',
            ],
            [
                'id' => 61,
                'user_id' => 61,
                'farm_location_id' => 1,
                'department_division_id' => 2,
                'access' => ',dash_mod,access_mod,access_set,alerttype_mod,alerttype_add,alerttype_edit,alerttype_del,approvals_mod,approvals_add,approvals_edit,approvals_del,audit_mod,cat_mod,cat_add,cat_edit,cat_del,deptdiv_mod,deptdiv_add,deptdiv_edit,deptdiv_del,farmloc_mod,farmloc_add,farmloc_edit,farmloc_del,forapprovals_mod,forapprovals_approve,forapprovals_deny,inventory_mod,inventory_add,inventory_edit,inventory_del,inventory_checkout,inventory_details,inventory_multiple,itemname_mod,itemname_add,itemname_edit,itemname_del,location_mod,location_add,location_edit,location_del,product_mod,product_add,product_edit,product_del,subcat_mod,subcat_add,subcat_edit,subcat_del,supplier_mod,supplier_add,supplier_edit,supplier_del,transtype_mod,transtype_add,transtype_edit,transtype_del,uom_mod,uom_add,uom_edit,uom_del,users_mod,users_grant,withreq_mod,withreq_add,withreq_edit,withreq_del,withser_mod,withser_add,withser_edit,withser_del,farminventory_mod,farminventory_edit,farminventory_del,farminventory_details,farminventory_add,inventory_diminish,reorder_edit,forapprovals_checkout,forapprovals_forrelease,forapprovals_intransit,forapprovals_received,forapprovals_update_mod,forapprovals_update_deny,reorder_mod,forapprovals_update_approve',
                'created_at' => '2022-08-15 13:29:50',
                'updated_at' => '2023-08-01 16:28:20',
            ],
        ]);

        // Seeder For Recruitment Stages
        RecruitmentStages::insert([
            [
                'stage' => 'Application',
                'color' => '#3498db', // Blue
                'description' => 'Initial stage where candidates submit their applications.',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            // Paper Screened
            [
                'stage' => 'Paper Screened',
                'color' => '#2A7DBA', // Red
                'description' => 'Stage where candidates are paper screened to assess their fit.',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'stage' => 'Initial Interviewed',
                'color' => '#9b59b6', // Purple
                'description' => 'Stage where candidates are initial interviewed to assess their fit.',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'stage' => 'Final Interviewed',
                'color' => '#f1c40f', // Yellow
                'description' => 'Stage where candidates are final interviewed to assess their fit.',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            // Job Offered
            [
                'stage' => 'Job Offered',
                'color' => '#e67e22', // Orange
                'description' => 'Stage where candidates are offered the position.',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'stage' => 'Hired',
                'color' => '#2ecc71', // Green
                'description' => 'Final stage where candidates are selected and hired.',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
        ]);

        // Seeder for Recruitment Statuses (Color Should be unique and based to the status)

        RecruitmentStatus::insert([
        [
            'id' => 1,
            'status' => 'Active',
            'color' => '#27ae60', // Green
            'description' => 'Candidate is actively being considered.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 2,
            'status' => 'Inactive',
            'color' => '#7f8c8d', // Gray
            'description' => 'Candidate is not currently being considered.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 3,
            'status' => 'On Hold',
            'color' => '#f1c40f', // Yellow
            'description' => 'Candidate is on hold.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 4,
            'status' => 'Open',
            'color' => '#2980b9', // Blue
            'description' => 'Candidate is open for consideration.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 5,
            'status' => 'Pending',
            'color' => '#e67e22', // Orange
            'description' => 'Candidate is pending further consideration.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 6,
            'status' => 'Withdrawn',
            'color' => '#c0392b', // Red
            'description' => 'Candidate has withdrawn.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 7,
            'status' => 'Close',
            'color' => '#34495e', // Dark Gray/Blue
            'description' => 'Candidate has closed their application.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 8,
            'status' => 'Rejected',
            'color' => '#e74c3c', // Red
            'description' => 'Candidate has been rejected.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        //declined
        [
            'id' => 9,
            'status' => 'Declined',
            'color' => '#f39c12', // Orange
            'description' => 'Candidate has declined the offer.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
    ]);


        // Seeder for sample Hiring Managers

        HiringManager::insert([
            [
                'id' => 1,
                'honorifics' => 'Mr.',
                'first_name' => 'John',
                'middle_name' => 'A.',
                'last_name' => 'Doe',
                'suffix' => 'Jr.',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'id' => 2,
                'honorifics' => 'Ms.',
                'first_name' => 'Jane',
                'middle_name' => 'B.',
                'last_name' => 'Smith',
                'suffix' => '',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'id' => 3,
                'honorifics' => 'Dr.',
                'first_name' => 'Alice',
                'middle_name' => '',
                'last_name' => 'Johnson',
                'suffix' => '',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'id' => 4,
                'honorifics' => 'Prof.',
                'first_name' => 'Bob',
                'middle_name' => 'C.',
                'last_name' => 'Williams',
                'suffix' => '',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'id' => 5,
                'honorifics' => 'Mr.',
                'first_name' => 'Charlie',
                'middle_name' => 'D.',
                'last_name' => 'Brown',
                'suffix' => '',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'id' => 6,
                'honorifics' => 'Ms.',
                'first_name' => 'Emily',
                'middle_name' => 'E.',
                'last_name' => 'Davis',
                'suffix' => '',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'id' => 7,
                'honorifics' => 'Dr.',
                'first_name' => 'Frank',
                'middle_name' => 'F.',
                'last_name' => 'Garcia',
                'suffix' => '',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
            [
                'id' => 8,
                'honorifics' => 'Prof.',
                'first_name' => 'Grace',
                'middle_name' => 'G.',
                'last_name' => 'Martinez',
                'suffix' => '',
                'active_status' => 1,
                'deleted_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
                'encoded_by_id' => 2,
            ],
        ]);

    // Seeder For Job Vacancies Tracker Statuses
    JobVacancyTrackerStatus::insert([
    [
        'id' => 1,
        'status' => 'Behind Schedule',
            'color' => '#e74c3c', // Red
            'description' => 'Job vacancy is behind schedule and needs immediate attention.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 2,
            'status' => 'On-Track',
            'color' => '#27ae60', // Green
            'description' => 'Job vacancy is on track for completion.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 3,
            'status' => 'Completed',
            'color' => '#2ecc71', // Light Green
            'description' => 'Job vacancy has been completed successfully.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 4,
            'status' => 'Cancelled',
            'color' => '#7f8c8d', // Gray
            'description' => 'Job vacancy has been cancelled.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 5,
            'status' => 'Pending',
            'color' => '#f1c40f', // Yellow
            'description' => 'Job vacancy is pending further action.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 6,
            'status' => 'In Progress',
            'color' => '#3498db', // Blue
            'description' => 'Job vacancy is currently in progress.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
        [
            'id' => 7,
            'status' => 'Open',
            'color' => '#46dd73', // Purple
            'description' => 'Job vacancy is open for applications.',
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => now(),
            'updated_at' => now(),
            'encoded_by_id' => 2,
        ],
    ]);


        // Seeder for Job Titles (Farm Related)
        $jobTitles = [
            'Software Engineer',
            'Project Manager',
            'Human Resources Manager',
            'Marketing Specialist',
            'Sales Representative',
            // Farm-related
            'Farm Manager',
            'Veterinarian',
            'Agricultural Technician',
            'Livestock Specialist',
            'Crop Scientist',
            'Irrigation Specialist',
            'Farm Equipment Operator',
            'Agricultural Engineer',
            'Poultry Specialist',
            'Aquaculture Technician',
            'Soil Scientist',
            'Farm Safety Officer',
            'Agricultural Economist',
            'Farm Supply Sales Representative',
            'Organic Farming Specialist',
        ];

        $now = now();
        $encodedBy = 2;

        JobTitle::insert(array_map(function ($title) use ($now, $encodedBy) {
            return [
            'title' => $title,
            'active_status' => 1,
            'deleted_status' => 0,
            'created_at' => $now,
            'updated_at' => $now,
            'encoded_by_id' => $encodedBy,
            ];
        }, $jobTitles));

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $totalApplicants = 60;
        $applicantChunk = 20;

        $jobTitles = JobTitle::inRandomOrder()->take(19)->get();

        $jobVacancies = collect();
        foreach ($jobTitles as $jobTitle) {
            $jobVacancies->push(JobVacancy::factory()->create([
                'job_title_id' => $jobTitle->id,
            ]));
        }

        $applicantIdCounter = 1;
        $usedJobVacancyIds = [];

        $stageIds = [1, 2, 3, 4, 5, 6]; // From Application to Hired

        for ($i = 0; $i < ($totalApplicants / $applicantChunk); $i++) {
            $availableJobVacancies = $jobVacancies->whereNotIn('id', $usedJobVacancyIds)->shuffle()->take($applicantChunk);

            $applicants = $availableJobVacancies->map(function ($jobVacancy) use (&$applicantIdCounter, &$usedJobVacancyIds) {
                $usedJobVacancyIds[] = $jobVacancy->id;
                return ApplicantData::factory()->make([
                    'id' => $applicantIdCounter++,
                    'job_vacancy_id' => $jobVacancy->id,
                ])->toArray();
            });

            DB::table('applicant_data')->insert($applicants->toArray());

            // Step 3: Create Candidates for each applicant with descending stage distribution
            $candidates = [];

            foreach ($applicants as $applicant) {
                $totalForApplicant = rand(20, 30);
                $base = $totalForApplicant;
                $stageDistribution = [];

                foreach ($stageIds as $i => $stageId) {
                    $count = max(1, intval($base / (2 + $i)));
                    $stageDistribution[$stageId] = $count;
                }

                foreach ($stageDistribution as $stageId => $count) {
                    for ($i = 0; $i < $count; $i++) {
                        $candidates[] = Candidates::factory()->make([
                            'applicant_data_id' => $applicant['id'],
                            'recruitment_stage_id' => $stageId,
                        ])->toArray();
                    }
                }
            }

            // Optional: shuffle the candidates array
            shuffle($candidates);

            DB::table('candidates')->insert($candidates);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    }
}
