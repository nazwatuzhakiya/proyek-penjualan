<?php


use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesController;
use App\Models\ActivityLog;
use App\Models\Sale;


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
});


require __DIR__ . '/auth.php';


Route::middleware(['auth'])->group(function () {

    // Halaman Utama Transaksi & Log jadi satu agar mudah dipantau
    Route::get('/dashboard', function () {
        $sales = Sale::latest()->get();

        // Mengambil log dengan pembagian halaman (misal: 10 data per halaman)
        $logs = ActivityLog::latest()->paginate(10);

        return view('dashboard', compact('sales', 'logs'));
    })->name('dashboard');


    Route::post('/sales', [SalesController::class, 'store'])->name('sales.store');
    Route::put('/sales/{id}', [SalesController::class, 'update'])->name('sales.update');
    Route::delete('/sales/{id}', [SalesController::class, 'destroy'])->name('sales.destroy');
    Route::delete('/clear-logs', function () {
        // Menghapus semua data di tabel activity_logs
        ActivityLog::truncate();

        return redirect()->back()->with('success', 'Semua jurnal log aktivitas berhasil dibersihkan!');
    })->name('logs.clear');
});
