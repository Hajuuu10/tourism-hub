<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Category;
use App\Models\CulturalEvent;
use App\Models\Destination;
use App\Models\EventTenant;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Rekap data utama
        $totalCategories = Category::count();
        $totalDestinations = Destination::count();
        $totalEvents = CulturalEvent::count();

        $totalTenants = EventTenant::where('status', 'approved')->count();

        // Rekap transaksi tiket yang sudah dibayar atau digunakan
        $paidBookings = Booking::whereIn('status', ['paid', 'used']);

        $totalBookings = (clone $paidBookings)->count();

        $totalRevenue = (clone $paidBookings)->sum('total_amount');

        // Jumlah tiket berdasarkan kuantitas item booking
        $totalTickets = BookingItem::whereHas('booking', function ($query) {
            $query->whereIn('status', ['paid', 'used']);
        })->sum('qty');

        // Rekap pendapatan per bulan pada tahun berjalan
        $monthlyData = Booking::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->whereIn('status', ['paid', 'used'])
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get()
            ->keyBy('month');

        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $monthlyReports = [];

        foreach ($monthNames as $number => $name) {
            $monthlyReports[] = [
                'month' => $name,
                'revenue' => $monthlyData[$number]->revenue ?? 0,
            ];
        }

        // Lima transaksi terbaru
        $latestBookings = Booking::latest()
            ->take(5)
            ->get();

        return view('admin.reports.index', compact(
            'totalCategories',
            'totalDestinations',
            'totalEvents',
            'totalTenants',
            'totalBookings',
            'totalTickets',
            'totalRevenue',
            'monthlyReports',
            'latestBookings'
        ));
    }
}
