<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LoginController;
// use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\ClassesController;
use App\Http\Controllers\Staff\StudentsController;
use App\Http\Controllers\Staff\StaffAttendanceController;
use App\Http\Controllers\Staff\StaffClassesController;
use App\Http\Controllers\Staff\StaffTeacherController;



/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::view('/about', 'about')->name('about');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Logout (ALL authenticated users)
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Staff Routes
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

            // students

          Route::get('/students', [StudentsController::class, 'index'])
            ->name('students');
            

            // Attendance
           Route::get('/attendance', [StaffAttendanceController::class, 'index'])
               ->name('attendance');
        

         // Classes 
          Route::get('/classes', [StaffClassesController::class, 'index'])
               ->name('classes');

               // staff contact page
            Route::get('/contact', [App\Http\Controllers\Staff\StaffContactController::class, 'index'])
                 ->name('contact');

            Route::post('/contact', [App\Http\Controllers\Staff\StaffContactController::class, 'store'])
                ->name('contact.store');

                // Teachers 
            Route::get('/teachers', [StaffTeacherController::class, 'index'])
                ->name('teachers');

        
    });


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Students CRUD
        Route::get('/students', [StudentController::class, 'index'])
            ->name('students');

        Route::post('/students', [StudentController::class, 'store'])
            ->name('students.store');

        Route::put('/students/{student}', [StudentController::class, 'update'])
            ->name('students.update');

        Route::delete('/students/{student}', [StudentController::class, 'destroy'])
            ->name('students.destroy');

        // Teachers (later)
       Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers');
    Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
    Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        // Attendance
        Route::get('/attendance', [AttendanceController::class, 'index'])
            ->name('attendance');

        Route::post('/attendance', [AttendanceController::class, 'store'])
            ->name('attendance.store');

// Admin contact page
Route::get('/contact', [App\Http\Controllers\Admin\ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [App\Http\Controllers\Admin\ContactController::class, 'store'])
    ->name('contact.store');

// classesssssss
    Route::get('/classes', [ClassesController::class, 'index'])
        ->name('classes');

    Route::post('/classes/store', [ClassesController::class, 'store'])
        ->name('classes.store');

    Route::post('/classes/update/{id}', [ClassesController::class, 'update'])
        ->name('classes.update');



});


/*
|--------------------------------------------------------------------------
| Default Laravel Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
