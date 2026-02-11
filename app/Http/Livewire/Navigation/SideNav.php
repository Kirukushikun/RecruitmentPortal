<?php

namespace App\Http\Livewire\Navigation;

use Livewire\Component;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Crypt;
use Auth;
use App\Http\Controllers\AccessController as AC;
use App\Http\Controllers\GeneralController as GC;
use App\Models\Access;

class SideNav extends Component
{
    public $route_title;
    public $access;

    public function mount()
    {

        $user_access = Access::where('user_id', Auth::id())->first();
        $access = $user_access->access;

        $accesses_array = explode(',', $access);
        $accesses = array_filter($accesses_array);

        $this->access = $accesses;

        $access_list = [
            'dash_mod' => ['title' => 'Dashboard', 'route' => 'dash', 'icon' => 'fas fa-tachometer'],
            // 'cat_add' => ['title' => 'Category', 'route' => 'category.div', 'icon' => 'fas fa-shopping-basket'],
            'rde_add' => ['title' => 'Recruitment Data', 'route' => 'applicant.data.div', 'icon' => 'fas fa-users'],
            'jv_add' => ['title' => 'Vacancy Tracker', 'route' => 'job.vacancy.div', 'icon' => 'fas fa-user-tie'],
            'recstat_add' => ['title' => 'Recruitment Status', 'route' => 'recruitment.status.div', 'icon' => 'fas fa-clipboard-list'],
            'recstag_add' => ['title' => 'Recruitment Stage', 'route' => 'recruitment.stage.div', 'icon' => 'fas fa-clipboard-list'],
            'trastat_add' => ['title' => 'Tracker Status', 'route' => 'job.vacancy.tracker.status.div', 'icon' => 'fas fa-clipboard-list'],
            'jt_add' => ['title' => 'Job Title', 'route' => 'job.title.div', 'icon' => 'fas fa-clipboard-list'],
            'hman_add' => ['title' => 'Hiring Manager', 'route' => 'hiring.manager.div', 'icon' => 'fas fa-user-tie'],
            'farmloc_add' => ['title' => 'Farm Location', 'route' => 'farm.location', 'icon' => 'fas fa-farm'],
            'deptdiv_add' => ['title' => 'Department/Division', 'route' => 'dept.div', 'icon' => 'fas fa-building'],
            'loc_add' => ['title' => 'Location', 'route' => 'location.div', 'icon' => 'fas fa-map'],

            'users_mod' => ['title' => 'Manage Users', 'route' => 'user', 'icon' => 'fas fa-users'],
            'access_mod' => ['title' => 'Access', 'route' => 'access', 'icon' => 'fas fa-gears'],
            'audit_mod' => ['title' => 'Audit Trail', 'route' => 'audit', 'icon' => 'fas fa-pencil-alt'],
        ];

        $this->route_title = []; // Initialize the route_title array

        foreach ($access_list as $key => $access) {
            if (in_array($key, $this->access)) {
                $this->route_title[$key] = $access_list[$key];
            }
        }
    }

    public function render()
    {
        return view('livewire.navigation.side-nav');
    }
}
