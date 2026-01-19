<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // 1. Statistik Utama
        $totalPendapatan = Booking::where('status', 'Selesai')->sum('price');
        $totalPesanan = Booking::where('status', 'Selesai')->count();
        $bookings = Booking::latest()->take(5)->get();

        // 2. Logika Grafik Mingguan (Real-time)
        $grafikPendapatan = [];
        $labelMinggu = [];

        for ($i = 3; $i >= 0; $i--) {
            $start = Carbon::now()->subWeeks($i)->startOfWeek();
            $end = Carbon::now()->subWeeks($i)->endOfWeek();

            $total = Booking::where('status', 'Selesai')
                ->whereBetween('created_at', [$start, $end])
                ->sum('price');

            $grafikPendapatan[] = $total;
            $labelMinggu[] = 'Minggu '.(4 - $i);
        }

        return view('admin.home', compact(
            'totalPendapatan',
            'totalPesanan',
            'bookings',
            'grafikPendapatan',
            'labelMinggu'
        ));
    }
}
