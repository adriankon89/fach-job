<?php

use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login'); 
})->name('login')->middleware('guest');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');

    if (auth()->attempt($credentials, $request->remember)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'Nieprawidłowe dane logowania.',
    ]);
})->name('login.post')->middleware('guest');

Route::get('/register', function () {
    return "Todo";
})->name('register');


Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply')->middleware('auth');
Route::post('/jobs/{job}/favorite', [FavouriteController::class, 'favorite'])->name('jobs.favorite')->middleware('auth');
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');
