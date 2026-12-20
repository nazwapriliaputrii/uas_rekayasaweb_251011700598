<?php
use App\Http\Controllers\{BidangController, LamaranController, LowonganController, PelamarController, ProfileController};
Route::view('/', 'welcome');
use Illuminate\Support\Facades\Route;


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->role.'.dashboard'))
        ->name('dashboard');

    foreach (['admin','perusahaan','pelamar'] as $role) {
        Route::view("/$role/dashboard", 'dashboard')
            ->middleware("role:$role")->name("$role.dashboard");
    }

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('role:perusahaan')->group(function () {
    Route::resource('lowongan', LowonganController::class)->only(['create','store']);
});
Route::middleware('role:admin,perusahaan')->group(function () {
    Route::resource('lowongan', LowonganController::class)->only(['edit','update','destroy']);
    Route::get('lowongan/{lowongan}/lamaran', [LamaranController::class, 'index'])->name('lamaran.index');
    Route::patch('lamaran/{lamaran}', [LamaranController::class, 'update'])->name('lamaran.update');
});
Route::resource('lowongan', LowonganController::class)->only(['index','show']);

Route::middleware('role:admin')->group(function () {
    Route::resource('bidang', BidangController::class)->except('show')
        ->parameters(['bidang' => 'bidang']);
});

Route::middleware('role:pelamar')->group(function () {
    Route::post('lowongan/{lowongan}/lamar', [LamaranController::class, 'store'])->name('lamaran.store');
    Route::get('lamaran-saya', [LamaranController::class, 'saya'])->name('lamaran.saya');
    Route::get('cv', [PelamarController::class, 'cv'])->name('cv.edit');
    Route::post('cv', [PelamarController::class, 'simpanCv'])->name('cv.update');
});
Route::get('pelamar/{pelamar}/cv', [PelamarController::class, 'unduh'])->name('cv.unduh');
Route::middleware('auth')->get('/api-token', function () {
    $user = auth()->user();
    $user->tokens()->where('name', 'dashboard')->delete();
    return response()->json(['token' => $user->createToken('dashboard')->plainTextToken]);
})->name('api.token');
