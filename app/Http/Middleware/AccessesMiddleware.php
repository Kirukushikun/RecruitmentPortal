<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Closure;
// use Illuminate\Support\Facades\Request;
use Symfony\Component\HttpFoundation\Response;

use App\Models\Access;
use Auth;

class AccessesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!Auth::check())
        {
            return redirect()->route('login');
        }else
        {
            $allowedModules = [
                'dash_mod' => ['route_name' => 'dash', 'route_uri' => 'dash'],

                'rde_mod' => ['route_name' => 'applicant.data.list', 'route_uri' => 'applicant-data/list'],
                'rde_add' => ['route_name' => 'applicant.data.div', 'route_uri' => 'applicant-data'],
                'rde_edit' => ['route_name' => 'applicant.data.div.show', 'route_uri' => 'applicant-data/show{id}'],
                'rde_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/ApplicantData'],
                'rde_export' => ['route_name' => 'applicant.export', 'route_uri' => 'applicant-data/export-applicants'],

                'jv_mod' => ['route_name' => 'job.vacancy.list', 'route_uri' => 'job-vacancy/list'],
                'jv_add' => ['route_name' => 'job.vacancy.div', 'route_uri' => 'job-vacancy'],
                'jv_edit' => ['route_name' => 'job.vacancy.div.show', 'route_uri' => 'job-vacancy/show'],
                'jv_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/JobVacancy'],

                'recstat_mod' => ['route_name' => 'recruitment.status.list', 'route_uri' => 'recruitment-status/list'],
                'recstat_add' => ['route_name' => 'recruitment.status.div', 'route_uri' => 'recruitment-status'],
                'recstat_edit' => ['route_name' => 'recruitment.status.div.show', 'route_uri' => 'recruitment-status/show'],
                'recstat_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/RecruitmentStatus'],

                'recstag_mod' => ['route_name' => 'recruitment.stage.list', 'route_uri' => 'recruitment-stages/list'],
                'recstag_add' => ['route_name' => 'recruitment.stage.div', 'route_uri' => 'recruitment-stages'],
                'recstag_edit' => ['route_name' => 'recruitment.stage.div.show', 'route_uri' => 'recruitment-stages/show'],
                'recstag_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/RecruitmentStage'],

                'trastat_mod' => ['route_name' => 'job.vacancy.tracker.status.list', 'route_uri' => 'job-vacancy-tracker-status/list'],
                'trastat_add' => ['route_name' => 'job.vacancy.tracker.status.div', 'route_uri' => 'job-vacancy-tracker-status'],
                'trastat_edit' => ['route_name' => 'job.vacancy.tracker.status.div.show', 'route_uri' => 'job-vacancy-tracker-status/show'],
                'trastat_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/TrackerStatus'],

                'jt_mod' => ['route_name' => 'job.title.list', 'route_uri' => 'job-title/list'],
                'jt_add' => ['route_name' => 'job.title.div', 'route_uri' => 'job-title'],
                'jt_edit' => ['route_name' => 'job.title.div.show', 'route_uri' => 'job-title/show'],
                'jt_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/JobTitle'],

                'hman_mod' => ['route_name' => 'hiring.manager.list', 'route_uri' => 'hiring-manager/list'],
                'hman_add' => ['route_name' => 'hiring.manager.div', 'route_uri' => 'hiring-manager'],
                'hman_edit' => ['route_name' => 'hiring.manager.div.show', 'route_uri' => 'hiring-manager/show'],
                'hman_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/HiringManager'],

                'farmloc_mod' => ['route_name' => 'farm.location.list', 'route_uri' => 'farm/location'],
                'farmloc_add' => ['route_name' => 'farm.location', 'route_uri' => 'farm/location'],
                'farmloc_edit' => ['route_name' => 'farm.location.show', 'route_uri' => 'farm/location/show'],
                'farmloc_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/FarmLocation'],

                'deptdiv_mod' => ['route_name' => 'department.list', 'route_uri' => 'department'],
                'deptdiv_add' => ['route_name' => 'dept.div', 'route_uri' => 'department'],
                'deptdiv_edit' => ['route_name' => 'dept.div.show', 'route_uri' => 'department/show'],
                'deptdiv_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/DepartmentDivision'],

                'loc_mod' => ['route_name' => 'location.list', 'route_uri' => 'location'],
                'loc_add' => ['route_name' => 'location.div', 'route_uri' => 'location'],
                'loc_edit' => ['route_name' => 'location.div.show', 'route_uri' => 'location/show'],
                'loc_del' => ['route_name' => 'delete.item', 'route_uri' => 'delete/Location'],


                'users_mod' => ['route_name' => 'user', 'route_uri' => 'user'],
                'users_grant' => ['route_name' => 'user.grant.access', 'route_uri' => 'user/grant/access'],

                'access_mod' => ['route_name' => 'access', 'route_uri' => 'access'],
                'access_set' => ['route_name' => 'access.set_acc', 'route_uri' => 'access/set'],

                'audit_mod' => ['route_name' => 'audit', 'route_uri' => 'audit'],

                'logout' => ['route_name' => 'logout', 'route_uri' => 'logout'],

                'cnd_mod' => ['route_name' => 'applicant.data.candidates', 'route_uri' => 'applicant-data/candidates/{id}'],
            ];

            $userAccess = Access::where('user_id', Auth::id())->value('access');
            $accesses = array_filter(explode(',', $userAccess));
            $fullRouteName = $request->route()->getName();
            array_push($accesses,'logout');
            array_push($accesses,'withser_filt_fd');
            array_push($accesses,'withser_filt_all');
            array_push($accesses,'withser_filt_rem');
            array_push($accesses,'gateser_filt_fd');
            array_push($accesses,'gateser_filt_all');
            array_push($accesses,'gateser_filt_rem');
            array_push($accesses,'cnd_mod');

            // dd($fullRouteName);

            $found = false;

            foreach ($allowedModules as $modules => $route_details) {
                if ($fullRouteName == $route_details['route_name'] && in_array($modules, $accesses)) {//z
                    return $next($request);
                }
            }

            // User doesn't have access to the current route
            abort(403, 'Oops, You Are Unauthorized To Access This Page!');
        }
    }
}
