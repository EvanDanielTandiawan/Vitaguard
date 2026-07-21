<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\DoctorScheduleController;

Auth::routes();

Route::get('/', fn() => redirect()->route('login'));
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::get('/categories/{id}/image', [CategoryController::class, 'getImage']);
Route::get('/articles/{id}/image', [ArticleController::class, 'getImage']);
Route::get('services/{service}/detail', [ServiceController::class, 'showDetail'])->name('services.showDetail');

Route::middleware(['auth'])->group(function () {

    Route::get('/home', function () {
        return redirect()->route('dashboard');
    })->name('home');


    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('members', MemberController::class)->except(['show']);
        Route::resource('services', ServiceController::class)->except(['index', 'show']);
        Route::resource('doctors', DoctorController::class)->except(['index', 'show']);
        Route::resource('articles', ArticleController::class)->except(['index', 'show']);
        Route::resource('categories', CategoryController::class)->except(['index', 'show']);

      
        Route::post('/ajax/categories/getEditForm', [CategoryController::class, 'getEditForm'])->name('categories.getEditForm');
        Route::post('/ajax/categories/getEditFormB', [CategoryController::class, 'getEditFormB'])->name('categories.getEditFormB');
        Route::post('/ajax/category/saveDataUpdate', [CategoryController::class, 'saveDataUpdate'])->name('categories.saveDataUpdate');
        Route::post('/ajax/category/deleteData', [CategoryController::class, 'deleteData'])->name('categories.deleteData');

       
        Route::post('/ajax/services/getEditForm', [ServiceController::class, 'getEditForm'])->name('services.getEditForm');
        Route::post('/ajax/services/getEditFormB', [ServiceController::class, 'getEditFormB'])->name('services.getEditFormB');
        Route::post('/ajax/services/saveDataUpdate', [ServiceController::class, 'saveDataUpdate'])->name('services.saveDataUpdate');
        Route::post('/ajax/services/deleteData', [ServiceController::class, 'deleteData'])->name('services.deleteData');

        
        Route::post('/ajax/doctors/getEditForm', [DoctorController::class, 'getEditForm'])->name('doctors.getEditForm');
        Route::post('/ajax/doctors/deleteData', [DoctorController::class, 'deleteData'])->name('doctors.deleteData');

       
        Route::post('/ajax/articles/getEditForm', [ArticleController::class, 'getEditForm'])->name('articles.getEditForm');
        Route::post('/ajax/articles/getEditFormB', [ArticleController::class, 'getEditFormB'])->name('articles.getEditFormB');
        Route::post('/ajax/articles/saveDataUpdate', [ArticleController::class, 'saveDataUpdate'])->name('articles.saveDataUpdate');
        Route::post('/ajax/articles/deleteData', [ArticleController::class, 'deleteData'])->name('articles.deleteData');

       
        Route::post('/ajax/consultations/getEditForm', [ConsultationController::class, 'getEditForm'])->name('consultations.getEditForm');
        Route::post('/ajax/consultations/saveDataUpdate', [ConsultationController::class, 'saveDataUpdate'])->name('consultations.saveDataUpdate');
        Route::post('/ajax/consultations/deleteData', [ConsultationController::class, 'deleteData'])->name('consultations.deleteData');
    });

  
    Route::middleware(['auth'])->group(function () {
        Route::get('/home', function () {
            return redirect()->route('dashboard');
        })->name('home');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        
        Route::get('/doctor-schedules', [DoctorScheduleController::class, 'index'])->name('doctor-schedules.index');
        Route::post('/doctor-schedules', [DoctorScheduleController::class, 'store'])->name('doctor-schedules.store');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

        Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
        Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');
        Route::get('/doctor-schedules/{doctorSchedule}/edit', [DoctorScheduleController::class, 'edit'])->name('doctor-schedules.edit');
        Route::put('/doctor-schedules/{doctorSchedule}', [DoctorScheduleController::class, 'update'])->name('doctor-schedules.update');
        Route::delete('/doctor-schedules/{doctorSchedule}', [DoctorScheduleController::class, 'destroy'])->name('doctor-schedules.destroy');

        Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

        Route::resource('consultations', ConsultationController::class);

        Route::get('/ajax/doctors/{doctor}/schedules', [DoctorScheduleController::class, 'getAvailableSchedules'])
            ->name('doctor-schedules.available');

 
        Route::get('/profile/edit', [UserController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [UserController::class, 'update'])->name('profile.update');

       
        Route::get('/consultations/{id}/chat', [ConsultationController::class, 'chat'])->name('consultations.chat');
        Route::post('/consultations/{id}/chat', [ConsultationController::class, 'sendMessage'])->name('consultations.sendMessage');
        Route::post('/consultations/{id}/close', [ConsultationController::class, 'closeConsultation'])->name('consultations.close');

      
        Route::get('/catalog', [FrontEndController::class, 'home'])->name('catalog');
        Route::get('/catalog/{service}', [FrontEndController::class, 'detail'])->name('catalog.detail');
        Route::get('/pilihan-layanan', [FrontEndController::class, 'showSelection'])->name('service-selection');
       
        Route::get('/katalog-dokter', [FrontEndController::class, 'doctorList'])->name('catalog.doctors');
        Route::put('/pilihan-layanan/{service}', [FrontEndController::class, 'addService'])->name('service-selection.put');
        Route::delete('/pilihan-layanan/{service}', [FrontEndController::class, 'removeService'])->name('service-selection.delete');
        Route::post('/checkout', [FrontEndController::class, 'checkout'])->name('checkout');
    });


});
