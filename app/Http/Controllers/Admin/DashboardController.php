<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\CulturalEvent;
use App\Models\Destination;
use App\Models\EventTenant;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalCategories' => Category::count(),
            'totalDestinations' => Destination::count(),
            'totalEvents' => CulturalEvent::count(),
            'pendingTenants' => EventTenant::where('status', 'pending')->count(),
            'totalBookings' => Booking::count(),
            'revenue' => Booking::whereIn('status', ['paid', 'used'])->sum('total_amount'),
        ]);
    }
}