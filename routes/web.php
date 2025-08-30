<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FlutterwaveController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [HomeController::class, 'index']);

Route::get('/home', [HomeController::class, 'redirect']);

Route::get('/tracking', [HomeController::class, 'tracking']);

Route::get('/paypage', [HomeController::class, 'paypage']);
Route::get('/services', [HomeController::class, 'services']);
Route::get('/contact', [HomeController::class, 'contact']);
Route::get('/admin_services', [HomeController::class, 'admin_services']);
Route::get('/admin_contact', [HomeController::class, 'admin_contact']);


Route::post('/service_upload', [AdminController::class, 'service_upload']);
Route::get('/edit_service/{id}', [AdminController::class, 'edit_service']);
Route::get('/edit_tracker/{id}', [AdminController::class, 'edit_tracker']);
Route::get('/del_service/{id}', [AdminController::class, 'del_service']);
Route::get('/del_tracker/{id}', [AdminController::class, 'del_tracker']);
Route::get('/pdf/{id}', [AdminController::class, 'pdf']);
Route::post('/service_id_upload/{id}', [AdminController::class, 'service_id_upload']);
Route::post('/tracking_id_upload/{id}', [AdminController::class, 'tracking_id_upload']);
Route::get('/admin_contact', [AdminController::class, 'admin_contact']);
Route::post('/contact_upload', [HomeController::class, 'contact_upload']);
Route::get('/shipment', [AdminController::class, 'shipment']);
Route::post('/tacking_upload', [AdminController::class, 'tacking_upload']);
Route::get('/track', [HomeController::class, 'track']);
Route::get('/detail_service/{id}', [HomeController::class, 'detail_service']);
Route::post('/change-language', [HomeController::class, 'changeLanguage']);





// Route::post('/pay', [App\Http\Controllers\PaymentController::class, 'redirectToGateway'])->name('pay');

// // Laravel 8 & 9
// Route::get('/payment/callback', [App\Http\Controllers\PaymentController::class, 'handleGatewayCallback']);
// The route that the button calls to initialize payment
Route::post('/pay', [FlutterwaveController::class, 'initialize'])->name('pay');
// The callback url after a payment
Route::get('/rave/callback', [FlutterwaveController::class, 'callback'])->name('callback');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
