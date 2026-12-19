<?php

namespace App\Http\Controllers;

use App\Models\CulturalEvent;
use App\Models\Destination;
use App\Models\RentalItem;
use Illuminate\Http\Request;

/** Katalog sewa: bisa dibuka tanpa login */
class RentalController extends Controller
{
    public function index(Request $request)
    {
        $items = RentalItem::active()->with(['destination', 'culturalEvent'])
            ->when($request->q, fn ($q, $v) => $q->where(
                fn ($w) => $w->where('name', 'like', "%{$v}%")->orWhere('pickup_location', 'like', "%{$v}%")
            ))
            ->when($request->type, fn ($q, $v) => $q->where('rental_type', $v))
            ->when($request->place, function ($q, $v) {
                [$kind, $id] = array_pad(explode('-', $v, 2), 2, null);
                $q->where($kind === 'd' ? 'destination_id' : 'cultural_event_id', $id);
            })
            ->latest()->paginate(9)->withQueryString();

        return view('public.rentals.index', [
            'items' => $items,
            'types' => collect(RentalItem::TYPES)->map(fn ($t) => $t['label']),
            'destinations' => Destination::orderBy('name')->pluck('name', 'id'),
            'events' => CulturalEvent::orderBy('title')->pluck('title', 'id'),
        ]);
    }

    public function show(RentalItem $rental)
    {
        abort_unless($rental->is_active, 404);

        return view('public.rentals.show', ['rental' => $rental->load(['destination', 'culturalEvent'])]);
    }
}