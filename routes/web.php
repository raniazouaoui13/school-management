<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StatisticsController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ROUTES PROTÉGÉES
Route::middleware(['auth'])->group(function () {

    // ADMIN
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/statistics', [StatisticsController::class, 'index'])
        ->name('admin.statistics');

    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('classes', ClasseController::class);
    Route::resource('subjects', SubjectController::class);

    // TEACHER
    Route::get('/teacher/dashboard', function () {
        return view('teacher.dashboard');
    })->name('teacher.dashboard');

    // STUDENT
    Route::get('/student/dashboard', function () {
        return view('student.dashboard');
    })->name('student.dashboard');

    Route::get('/student/courses', function () {
        return view('student.courses');
    })->name('student.courses');

    Route::get('/student/notes', function () {
        return view('student.notes');
    })->name('student.notes');

    Route::get('/student/schedule', function () {
        return view('student.schedule');
    })->name('student.schedule');

    Route::get('/student/profile', function () {
        return view('student.profile');
    })->name('student.profile');
});
