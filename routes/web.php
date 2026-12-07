
<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('show.login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('store.login');

Route::middleware(['auth', 'role:seller','role:buyer'])->group(function () {

    Route::get('/seller', function () {return view('auth.seller');})->name('seller.dashboard');
    Route::get('/buyer', function () {return view('auth.buyer');})->name('buyer.dashboard');

});
