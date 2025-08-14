<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ParkingSpot; // Impor model ParkingSpot
use App\Models\parkingLog; // Impor model ParkingLog
use App\Models\Member; // Impor model Member
use Carbon\Carbon; // Impor Carbon untuk menangani tanggal

class DashboardController extends Controller
{
    public function index()
    {
        // --- Menghitung Statistik untuk Kartu ---
        $now = Carbon::now();
        
        // Menghitung jumlah log parkir di bulan dan tahun ini
        $carsPerMonth = ParkingLog::whereMonth('time_in', $now->month)->whereYear('time_in', $now->year)->count();
        
        // Menjumlahkan total_fee di bulan dan tahun ini
        $incomePerMonth = ParkingLog::whereMonth('time_in', $now->month)->whereYear('time_in', $now->year)->sum('total_fee');
        
        // Menjumlahkan total_fee di tahun ini
        $incomePerYear = ParkingLog::whereYear('time_in', $now->year)->sum('total_fee');
        
        // Menghitung total anggota yang terdaftar
        $totalMembers = Member::count();

        // 1. Ambil semua data dari tabel parking_spots menggunakan Model
        $parkingSpots = ParkingSpot::orderBy('spots_name', 'asc')->get();

        $recentLogs = ParkingLog::with(['car', 'parkingSpot'])
                                ->latest('time_in') // Urutkan berdasarkan waktu masuk terbaru
                                ->take(5) // Ambil 5 data teratas
                                ->get();

        // 2. Kirim data tersebut ke sebuah view bernama 'dashboard'
        return view('dashboard', [
            'spots' => $parkingSpots,
            'recentLogs' => $recentLogs,
            'carsPerMonth' => $carsPerMonth,
            'incomePerMonth' => $incomePerMonth,
            'incomePerYear' => $incomePerYear,
            'totalMembers' => $totalMembers,
        ]);
    }

    // --- TAMBAHKAN METHOD BARU DI BAWAH INI ---
    /**
     * Menyediakan data status parkir sebagai JSON.
     */
    public function getStatus()
    {
        $parkingSpots = ParkingSpot::orderBy('spots_name', 'asc')->get();
        // Mengembalikan data sebagai JSON
        return response()->json($parkingSpots);
    }

    /**
     * Menyediakan data untuk grafik laporan (7 hari terakhir).
     */
    public function getChartData()
    {
        $labels = [];
        $data = [];
        $now = Carbon::now();

        // Generate label dan data untuk 10 jam terakhir
        for ($i = 9; $i >= 0; $i--) {
            // Label jam (e.g., "01AM", "11PM")
            $hour = $now->copy()->subHours($i);
            $labels[] = $hour->format('hA'); 
            
            // Data jumlah mobil (angka acak antara 10 dan 80)
            $data[] = rand(10, 80);
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }

    /**
     * Menyediakan data untuk grafik performa parkir bulanan.
     */
    public function getPerformanceData()
    {
        $labels = [];
        $data = [];
        
        // Ambil data untuk 6 bulan terakhir
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            // Label bulan (e.g., "Jan", "Feb")
            $labels[] = $month->format('M');
            
            // Hitung jumlah mobil di bulan tersebut
            $count = ParkingLog::whereMonth('time_in', $month->month)
                               ->whereYear('time_in', $month->year)
                               ->count();
            $data[] = $count;
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }
}
