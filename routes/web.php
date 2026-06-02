<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\OwnerController;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;

// login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('auth.login');

// register
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/register-user', [AuthController::class, 'create'])->name('auth.create');

// logout
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');


Route::prefix('/employee')->middleware('role:employee')->group(function () {
    // dashboard
    Route::get('/dashboard', [EmployeeController::class, 'index'])->name('employee.dashboard');
    // apply for job
    Route::post('/apply-job/{job_id}', [EmployeeController::class, 'apply'])->name('employee.apply');

    // display the form
    Route::get('/add-resume', [EmployeeController::class, 'addResumeForm'])->name('employee.addResume');
    Route::post('/add-resume', [EmployeeController::class, 'storeResume'])->name('employee.resumeStore');

    // view resume
    Route::get('/view-resume', [EmployeeController::class, 'viewResume'])->name('employee.viewResume');

    // view application status
    Route::get('/view-application-status', [EmployeeController::class, 'viewApplicationStatus'])->name('employee.jobStatus');

    // add skill
    Route::get('/add-skills', [EmployeeController::class, 'addSkillForm'])
        ->name('employee.addSkill');

    Route::post('/add-skills', [EmployeeController::class, 'storeSkill'])
        ->name('employee.skillStore');
});

// view resume
Route::get('/applications/{application}/resume', [EmployeeController::class, 'viewApplicationResume'])
    ->name('applications.resume');

Route::prefix('/hr')->middleware('role:HR')->group(function () {
    // dashboard
    Route::get('/dashboard', [HRController::class, 'index'])->name('hr.dashboard');
    // add job
    Route::get('/job-form', [HRController::class, 'show'])->name('hr.showForm');
    Route::post('/add', [HRController::class, 'create'])->name('hr.createJob');

    //job list
    Route::get('/job-list', [HRController::class, 'jobList'])->name('hr.jobList');

    // hr accept/reject route
    Route::post('/applications/{application}/decision', [HRController::class, 'applicationStatus'])->name('hr.applications.applicationStatus');

    // job edit
    Route::get('/job/{job}/edit', [HRController::class, 'edit'])->name('hr.job.edit');
    Route::put('/job/{job}', [HRController::class, 'update'])->name('hr.job.update');

    // job delete
    Route::delete('/job/{job}', [HRController::class, 'destroy'])->name('hr.job.delete');
});

Route::prefix('/manager')->middleware('role:Manager')->group(function () {
    // dashboard
    Route::get('/dashboard', [ManagerController::class, 'show'])->name('manager.dashboard');
    // manager accept/reject route
    Route::post('/applications/{application}/decision', [ManagerController::class, 'applicationStatus'])->name('manager.applications.applicationStatus');
});


Route::prefix('/owner')->middleware('role:Owner')->group(function () {
    // dashboard
    Route::get('/dashboard', [OwnerController::class, 'index'])->name('owner.dashboard');
    // register company
    Route::get('/register-form', [OwnerController::class, 'showForm'])->name('owner.showform');
    Route::post('/register-company', [OwnerController::class, 'registerCompany'])->name('owner.registerCompany');

    // owner accept/reject route
    Route::post('/applications/{application}/decision', [OwnerController::class, 'applicationStatus'])->name('owner.applications.applicationStatus');
});



// redis route
Route::get('/redis-test', function () {
    Redis::set('name', 'Laravel');
    return Redis::get('name');
});
