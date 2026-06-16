<?php

use App\Http\Middleware\EnsureUserIsAuthenticated;
use App\Http\Middleware\EnsureUserIsNotAuthenticated;
use App\Http\Middleware\CheckUserIdIsZero;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\PatientController;
use App\Http\Controllers\admin\AppointmentsController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\MedicineCategoryController;
use App\Http\Controllers\admin\MedicineController;
use App\Http\Controllers\admin\PrescriptionController;



// Route::get('/temp',[AppointmentsController::class, 'searchPatients']);

Route::middleware(EnsureUserIsNotAuthenticated::class)->group(function () {

    Route::get('/', function () {
    return view('auth.login');
});


Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
});


    Route::prefix('admin')->middleware(EnsureUserIsAuthenticated::class)->group(function () {


Route::get('/patients/search', [AppointmentsController::class, 'searchPatients'])
    ->name('admin.patients.search');


        Route::get('/medicines/search', [PrescriptionController::class, 'searchMedicine'])->name('medicines.search')->middleware(CheckUserIdIsZero::class);

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/ongoing-appointment', [DashboardController::class, 'getOngoingAppointment']);


        Route::post('/logout', [LoginController::class, 'logout']);

        Route::controller(PatientController::class)->group(function(){
            Route::get('patients/index','index');
            Route::post('patients/store','store');
            Route::get('patients/{id}','edit');
            Route::put('patients/update/{id}','update');
            Route::delete('patients/{id}/delete','destroy');
            Route::get('make-prescription/{id}','makePrescription');


        });

        Route::controller(AppointmentsController::class)->group(function(){
            Route::get('appointments/index2', 'filter');
            Route::get('appointments/index','index');
            Route::post('appointments/store','store');
            Route::get('appointments/{id}','edit');
            Route::put('appointments/update/{id}','update');
            Route::delete('appointments/{id}/delete','destroy');
            Route::get('doctors/search','searchDoctors');


        });



        Route::controller(UserController::class)->middleware(CheckUserIdIsZero::class)->group(function(){
            Route::get('users/index','index');
            Route::post('users/store','store');
            Route::get('users/{id}','edit');
            Route::put('users/update/{id}','update');
            Route::delete('users/{id}/delete','destroy');
        });

        Route::controller(MedicineCategoryController::class)->middleware(CheckUserIdIsZero::class)->group(function(){
            Route::get('medicine-categories/index','index');
            Route::post('medicine-categories/store','store');
            Route::get('medicine-categories/{id}','edit');
            Route::put('medicine-categories/update/{id}','update');
            Route::delete('medicine-categories/{id}/delete','destroy');
        });

        Route::controller(MedicineController::class)->middleware(CheckUserIdIsZero::class)->group(function(){
        Route::get('medicines/index','index');
        Route::post('medicines/store','store');
        Route::get('medicines/{id}','edit');
        Route::put('medicines/update/{id}','update');
        Route::delete('medicines/{id}/delete','destroy');
        });

        Route::controller(PrescriptionController::class)->middleware(CheckUserIdIsZero::class)->group(function(){
            // Route::get('prescriptions/{id}','index');
            Route::post('prescriptions/store','store');
            Route::get('prescriptions/create/{id?}','create');
            Route::get('prescriptions/create-wa','createWA');
            Route::post('prescriptions/store-wa','storeWA');
            Route::get('prescriptions/show/{id}','show')->name('admin.prescriptions.show');
            Route::get('prescriptions/sendWhatsapp/{id}','sendWhatsapp');

            // Route::get('medicines/{id}','edit');
            // Route::put('medicines/update/{id}','update');
            // Route::delete('medicines/{id}/delete','destroy');
        });


});
