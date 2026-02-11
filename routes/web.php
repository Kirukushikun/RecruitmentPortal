<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
	AuthenticationController,
	LoginController,
	DashboardController,
	AuditController,
	UsersController,
	AccessController,
	FarmLocationController,
    DepartmentDivisionController,
    LocationController,
    CategoryController,
    DeleteController,
    ApplicantDataController,
    JobTitleController,
    HiringManagerController,
    RecruitmentStagesController,
    RecruitmentStatusController,
    JobVacancyController,
    JobVacancyTrackerStatusController,
    ApplicantFormController


};

// use App\Livewire\Public\ApplicantForm;
// use App\Livewire\Public\ApplicantView;
Route::get('/apply', [ApplicantFormController::class, 'index'])->name('applicant.form');

Route::get('/app-login/{id}', [AuthenticationController::class, 'app_login'])->name('app.login');
Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware(['cenw', 'auth', 'cors'])->group(function() {


	Route::get('/', [DashboardController::class, 'dash'])->name('dash');

	Route::get('/audit', [AuditController::class, 'trail'])->name('audit');

	Route::get('/user', [UsersController::class, 'userJsonToDataTables'])->name('user');
	Route::get('/user/grant/access/{id}', [UsersController::class, 'usersGrantAccess'])->name('user.grant.access');

	Route::get('/delete/{type}/{id}', [DeleteController::class, 'delete'])->name('delete.item');

	Route::prefix('/farm/location')->group(function () {
	    Route::get('/', [FarmLocationController::class, 'farmLocation'])->name('farm.location');
	    Route::get('/show/{id?}', [FarmLocationController::class, 'showFarmLocation'])->name('farm.location.show');
	    Route::get('/list', [FarmLocationController::class, 'flList'])->name('farm.location.list');
	    Route::get('/list/{field_name?}/{field_value?}', [FarmLocationController::class, 'flLocationOrDepartment'])->name('farm.location.location');
	    Route::get('/list/all/fl/rf', [FarmLocationController::class, 'flRemoveFilter'])->name('farm.location.removefilter');
	});

	Route::prefix('/department')->group(function () {
	    Route::get('/', [DepartmentDivisionController::class, 'deptDiv'])->name('dept.div');
	    Route::get('/show/{id?}', [DepartmentDivisionController::class, 'showDeptDiv'])->name('dept.div.show');
	    Route::get('/list', [DepartmentDivisionController::class, 'ddList'])->name('department.list');
	    Route::get('/list/{field_name?}/{field_value?}', [DepartmentDivisionController::class, 'ddLocationOrDepartment'])->name('department.location');
	    Route::get('/list/all/dd/rf', [DepartmentDivisionController::class, 'ddRemoveFilter'])->name('department.removefilter');
	});

    Route::prefix('/location')->group(function () {
	    Route::get('/', [LocationController::class, 'deptLoc'])->name('location.div');
	    Route::get('/show/{id?}', [LocationController::class, 'showDeptLoc'])->name('location.div.show');
	    Route::get('/list', [LocationController::class, 'ddList'])->name('location.list');
	    Route::get('/list/{field_name?}/{field_value?}', [LocationController::class, 'ddLocation'])->name('location.location');
	    Route::get('/list/all/dd/rf', [LocationController::class, 'ddRemoveFilter'])->name('location.removefilter');
	});

	Route::prefix('/category')->group(function () {
	    Route::get('/', [CategoryController::class, 'categoryDiv'])->name('category.div');
	    Route::get('/show/{id?}', [CategoryController::class, 'showCategoryDiv'])->name('category.div.show');
	    Route::get('/list', [CategoryController::class, 'categoryList'])->name('category.list');
	});

    Route::prefix('/applicant-data')->group(function () {
	    Route::get('/', [ApplicantDataController::class, 'applicantDataDiv'])->name('applicant.data.div');
	    Route::get('/show/{id?}', [ApplicantDataController::class, 'showApplicantDataDiv'])->name('applicant.data.div.show');
	    Route::get('/list', [ApplicantDataController::class, 'applicantDataList'])->name('applicant.data.list');
        Route::get('/candidates/{id}', [ApplicantDataController::class, 'getCandidates'])->name('applicant.data.candidates');
        Route::get('/export-applicants', [ApplicantDataController::class, 'export'])->name('applicant.export');
	});


    Route::prefix('/job-titles')->group(function () {
	    Route::get('/', [JobTitleController::class, 'jobTitleDiv'])->name('job.title.div');
	    Route::get('/show/{id?}', [JobTitleController::class, 'showJobTitleDiv'])->name('job.title.div.show');
	    Route::get('/list', [JobTitleController::class, 'jobTitleList'])->name('job.title.list');
	});

    Route::prefix('/hiring-managers')->group(function () {
	    Route::get('/', [HiringManagerController::class, 'hiringManagerDiv'])->name('hiring.manager.div');
	    Route::get('/show/{id?}', [HiringManagerController::class, 'showHiringManagerDiv'])->name('hiring.manager.div.show');
	    Route::get('/list', [HiringManagerController::class, 'hiringManagerList'])->name('hiring.manager.list');
	});

    Route::prefix('/recruitment-stages')->group(function () {
	    Route::get('/', [RecruitmentStagesController::class, 'recruitmentStageDiv'])->name('recruitment.stage.div');
	    Route::get('/show/{id?}', [RecruitmentStagesController::class, 'showRecruitmentStageDiv'])->name('recruitment.stage.div.show');
	    Route::get('/list', [RecruitmentStagesController::class, 'recruitmentStageList'])->name('recruitment.stage.list');
	});

    Route::prefix('/recruitment-statuses')->group(function () {
	    Route::get('/', [RecruitmentStatusController::class, 'recruitmentStatusDiv'])->name('recruitment.status.div');
	    Route::get('/show/{id?}', [RecruitmentStatusController::class, 'showRecruitmentStatusDiv'])->name('recruitment.status.div.show');
	    Route::get('/list', [RecruitmentStatusController::class, 'recruitmentStatusList'])->name('recruitment.status.list');
	});

    Route::prefix('/job-vacancy')->group(function () {
	    Route::get('/', [JobVacancyController::class, 'jobVacancyDiv'])->name('job.vacancy.div');
	    Route::get('/show/{id?}', [JobVacancyController::class, 'showJobVacancyDiv'])->name('job.vacancy.div.show');
	    Route::get('/list', [JobVacancyController::class, 'jobVacancyList'])->name('job.vacancy.list');
	});

    Route::prefix('/job-vacancy-tracker-status')->group(function () {
	    Route::get('/', [JobVacancyTrackerStatusController::class, 'jobVacancyTrackerStatusDiv'])->name('job.vacancy.tracker.status.div');
	    Route::get('/show/{id?}', [JobVacancyTrackerStatusController::class, 'showJobVacancyTrackerStatusDiv'])->name('job.vacancy.tracker.status.div.show');
	    Route::get('/list', [JobVacancyTrackerStatusController::class, 'jobVacancyTrackerStatusList'])->name('job.vacancy.tracker.status.list');
	});



	// Route For Access
	Route::get('/access', [AccessController::class, 'farmAccess'])->name('access');
	Route::get('/access/set/{id}/{fullname}/{action}', [AccessController::class, 'set_acc'])->name('access.set_acc');
});

Route::get('/applicant/register', [ApplicantFormController::class, 'viewRegister'])->name('applicant.register');
Route::get('/applicant/signin', [ApplicantFormController::class, 'viewSignin'])->name('applicant.signin');
// Route::get('/applicant/logout', [ApplicantFormController::class, 'logout'])->name('logout');

Route::middleware(['auth:applicant', 'cors'])->group(function() {
    Route::get('/applicant/dashboard', [ApplicantFormController::class, 'viewDash'])->name('applicant.dashboard');
});
