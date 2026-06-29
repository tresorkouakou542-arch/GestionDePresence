<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PresenceController;
use Illuminate\Support\Facades\Route;
use App\Models\Presence;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
| DASHBOARD
*/
Route::get('/dashboard', function () {

    $presences = Presence::where('user_id', auth()->id())
        ->orderBy('date', 'desc')
        ->get();

    return view('dashboard', compact('presences'));

})->middleware(['auth', 'verified'])->name('dashboard');

/*
| AUTH PROTECTED ROUTES
*/
Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // DÉPART
    Route::post('/depart', [PresenceController::class, 'depart'])->name('depart');

    // ADMIN PRESENCES
    Route::get('/admin/presences', [PresenceController::class, 'index'])->name('admin.presences');

});

require __DIR__.'/auth.php';