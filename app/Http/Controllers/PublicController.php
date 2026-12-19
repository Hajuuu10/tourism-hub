<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CulturalEvent;
use App\Models\Destination;
use App\Models\EventTenant;
use Illuminate\Http\Request;

class PublicController extends Controller
{
        public function home()
    {
        // Event: mendatang lebih dulu, lalu yang sudah selesai (maks. 8 kartu)
        $upcoming = CulturalEvent::with('category')
            ->whereDate('event_date', '>=', today())
            ->orderBy('event_date')
            ->take(8)
            ->get();

        $past = CulturalEvent::with('category')
            ->whereDate('event_date', '<', today())
            ->orderByDesc('event_date')
            ->take(4)
            ->get();

        return view('public.home', [
            'destinations' => Destination::with('category')->latest()->take(8)->get(),
            'events' => $upcoming->concat($past)->take(8)->values(),
            'tenantCount' => EventTenant::where('status', 'approved')->count(),
        ]);
    }

    public function destinations(Request $request)
    {
        $destinations = Destination::with('category')
            ->when($request->q, fn ($query, $v) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$v}%")->orWhere('location', 'like', "%{$v}%")
            ))
            ->when($request->category, fn ($query, $v) => $query->where('category_id', $v))
            ->when($request->type, fn ($query, $v) => $query->where('type', $v))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.destinations.index', [
            'destinations' => $destinations,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function destinationShow(Destination $destination)
    {
        $destination->load([
            'category',
            'rentalItems' => fn ($query) => $query->where('is_active', true),
        ]);

        return view('public.destinations.show', compact('destination'));
    }

    public function events(Request $request)
    {
        $events = CulturalEvent::with('category')
            ->when($request->q, fn ($query, $v) => $query->where(
                fn ($w) => $w->where('title', 'like', "%{$v}%")->orWhere('venue', 'like', "%{$v}%")
            ))
            ->when($request->category, fn ($query, $v) => $query->where('category_id', $v))
            ->orderBy('event_date')
            ->paginate(9)
            ->withQueryString();

        return view('public.events.index', [
            'events' => $events,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function eventShow(CulturalEvent $event)
    {
        $event->load([
            'category',
            'eventTenants' => fn ($query) => $query->where('status', 'approved')->with('umkmMerchant'),
            'rentalItems' => fn ($query) => $query->where('is_active', true),
        ]);

        return view('public.events.show', compact('event'));
    }

    public function tenants(Request $request)
    {
        $tenants = EventTenant::with(['culturalEvent', 'umkmMerchant'])
            ->where('status', 'approved')
            ->when($request->category, fn ($query, $v) => $query->whereHas(
                'umkmMerchant', fn ($m) => $m->where('category', $v)
            ))
            ->get()
            ->groupBy('cultural_event_id');

        return view('public.tenants.index', compact('tenants'));
    }
}