<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB; // Pastikan ini ada di atas
use App\Http\Controllers\DashboardController; // Tambahkan ini di atas

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/dashboard', [DashboardController::class, 'index']);

// Route ini akan mengembalikan status parkir dalam format JSON
Route::get('/api/parking-status', [DashboardController::class, 'getStatus']);

// Route ini akan mengembalikan data untuk chart dalam format JSON
Route::get('/api/chart-data', [DashboardController::class, 'getChartData']);

// Route ini akan mengembalikan data untuk chart performa
Route::get('/api/performance-data', [DashboardController::class, 'getPerformanceData']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// --- TAMBAHKAN KODE DI BAWAH INI ---

/**
 * Route ini akan menerima data dari ESP32 untuk mengupdate status spot parkir.
 * ESP32 akan mengirim request ke: http://[alamat-ip-komputermu]/api/update-spot
 */
Route::post('/update-spot', function (Request $request) {
    // 1. Validasi data yang masuk dari ESP32
    // Pastikan ada 'spot_name' dan 'is_occupied' di dalam data yang dikirim.
    $validatedData = $request->validate([
        'spot_name' => 'required|string|max:10',
        'is_occupied' => 'required|boolean',
    ]);

    // 2. Update data di database
    // Cari baris di tabel 'parking_spots' yang 'spot_name'-nya cocok,
    // lalu update kolom 'is_occupied' dengan data baru.
    DB::table('parking_spots')
        ->where('spot_name', $validatedData['spot_name'])
        ->update(['is_occupied' => $validatedData['is_occupied']]);

    // 3. Kirim balasan ke ESP32 (untuk debugging)
    // Ini memberitahu ESP32 bahwa data sudah berhasil diterima dan diupdate.
    return response()->json([
        'status' => 'success',
        'message' => 'Spot ' . $validatedData['spot_name'] . ' has been updated to ' . ($validatedData['is_occupied'] ? 'occupied' : 'empty')
    ]);
});
