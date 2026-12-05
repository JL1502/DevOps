<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
});

// Request routes: protected by auth. Login routes stay in auth.php (guest-accessible).
// /requests/create must be declared BEFORE /requests/{serviceRequest}.
Route::middleware('auth')->group(function () {
    Route::get('/requests', [ServiceRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [ServiceRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [ServiceRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('requests.show');
    Route::patch('/requests/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus'])->name('requests.updateStatus');
});

require __DIR__.'/auth.php';

use Illuminate\Support\Facades\DB;
Route::get('/health', function () {
    try {
        DB::select('select 1');
        $db = true;
    } catch (\Throwable $e) {
        $db = false;
    }
    return response()->json([
        'status'  => $db ? 'ok' : 'error',
        'version' => config('app.version'),
    ], $db ? 200 : 503);
});

// ---- Laboratory 10: liveness and readiness (add at the bottom of routes/web.php) ----
// "use Illuminate\Support\Facades\DB;" is already in the file from Laboratory 8.
Route::get('/health/live', function () {
    return response()->json(['status' => 'live'], 200);
});

Route::get('/health/ready', function () {
    try {
        DB::select("SELECT 1");
        return response()->json(['status' => 'ready'], 200);
    } catch (\Throwable $e) {
        // Generic status only: never expose exception details or credentials.
        return response()->json(['status' => 'unavailable'], 503);
    }
});