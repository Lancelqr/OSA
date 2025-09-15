<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\DocumentRequestController;
use App\Http\Controllers\DisciplinaryCaseController;
use App\Http\Controllers\OrganizationsController;
use App\Http\Controllers\PublicationsController;
use App\Http\Controllers\SportsTeamController;

// Home route
Route::get('/dashboard', function () {
    return view('dashboard');
});

// Students
Route::resource('students', StudentsController::class);

// Staff
Route::resource('staff', StaffController::class);

// Documents
Route::resource('documents', DocumentRequestController::class);

// Discipline
Route::resource('discipline', DisciplinaryCaseController::class);

// Organizations
Route::resource('organizations', OrganizationsController::class);

// Publications
Route::resource('publications', PublicationsController::class);

// Sports
Route::resource('sports', SportsTeamController::class);
