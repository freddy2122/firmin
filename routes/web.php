<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\CoachingOfferController;
use App\Http\Controllers\CalendlyController;


use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/formations',[UserController::class,'formations'])->name('formations');
Route::get('/coaching',[UserController::class,'coaching'])->name('coaching');
Route::get('/conference',[UserController::class,'conference'])->name('conference');
Route::get('/livres',[UserController::class,'livres'])->name('livres');
Route::get('/contact',[UserController::class,'contact'])->name('contact');
Route::get('/poadcast',[UserController::class,'poadcast'])->name('poadcast');
Route::get('/detail-livre',[UserController::class,'detail_livres'])->name('detail_livres');

Route::post('/livres/{id}/acheter', [LivreController::class, 'acheter'])->name('livres.acheter');
Route::get('/fedapay/callback', [LivreController::class, 'fedapayCallback'])->name('fedapay.callback');
Route::get('/fedapay/success', [LivreController::class, 'fedapaySuccess'])->name('fedapay.success');
Route::get('/fedapay/cancel', [LivreController::class, 'fedapayCancel'])->name('fedapay.cancel');

Route::match(['get', 'post'], '/fedapay/callback', [App\Http\Controllers\FedaPayController::class, 'callback'])->name('callback');
Route::get('/fedapay/success/{offre}', [App\Http\Controllers\FedaPayController::class, 'success'])->name('success');


Route::post('/fedapay/checkout', [App\Http\Controllers\FedaPayController::class, 'checkout'])->name('fedapay.checkout');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/livres', [LivreController::class, 'index'])->name('livres.index');
    Route::post('/admin/livres', [LivreController::class, 'store'])->name('livres.store');

    Route::resource('admin/coaching-offers', CoachingOfferController::class);

Route::get('/admin/calendly/event-types', [CalendlyController::class, 'index'])->name('admin.calendly.event_types');


});

require __DIR__.'/auth.php';
