<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\PosController; 
use App\Http\Controllers\SaleController;
use App\Models\Branch;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');


// Example of a protected route that only logged-in users can see
Route::get('/dashboard', function () {
    return 'Welcome to your dashboard!';
})->middleware('auth');

Route::get('/', [PosController::class, 'index'])->name('pos.index');

// This route is still needed for the 'Add' buttons in the view
Route::get('/pos/add/{product}', [PosController::class, 'add'])->name('pos.add');
Route::get('/login', function () {
    $branches = Branch::all(); // <-- 2. Get all branches from the database
    return view('auth.login', ['branches' => $branches]); // <-- 3. Pass the data to the view
})->name('login');

Route::get('/register', function () {
    $branches = Branch::all(); // <-- Do the same for the register page
    return view('auth.register', ['branches' => $branches]);
})->name('register');

// Routes to HANDLE the form submissions
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', function () {
    $branches = Branch::all(); // Get all branches
    return view('register', ['branches' => $branches]); // Pass them to the view
})->name('register');

// Route to HANDLE the registration form submission
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');