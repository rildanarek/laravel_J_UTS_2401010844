<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;

Route::get('/', [RestaurantController::class, 'home'])->name('home');

Route::get('/home', [RestaurantController::class, 'home']);
Route::get('/menu', [RestaurantController::class, 'menu'])->name('menu');
Route::get('/about', [RestaurantController::class, 'about'])->name('about');
Route::get('/contact', [RestaurantController::class, 'contact'])->name('contact');

Route::get('/reservation', function () {return view('restaurant.reservation');})->name('reservation.form');

Route::post('/reservation', [RestaurantController::class, 'reservation'])->name('reservation');
