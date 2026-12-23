<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CulturalEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CulturalEventController extends Controller
{
    // Menampilkan daftar event
    public function index()
    {
        $events = CulturalEvent::with('category')
            ->withCount('eventTenants')
            ->latest()
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    // Form tambah event
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.events.create', compact('categories'));
    }

    // Menyimpan event
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'ticket_price' => 'required|integer|min:0',
            'ticket_quota' => 'required|integer|min:1',
            'tenant_quota' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        CulturalEvent::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    // Form edit event
    public function edit(CulturalEvent $event)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.events.edit', compact(
            'event',
            'categories'
        ));
    }

    // Memperbarui event
    public function update(Request $request, CulturalEvent $event)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'ticket_price' => 'required|integer|min:0',
            'ticket_quota' => 'required|integer|min:1',
            'tenant_quota' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui!');
    }

    // Menghapus event
    public function destroy(CulturalEvent $event)
    {
        $hasTenant = $event->eventTenants()->exists();

        $hasBooking = DB::table('booking_items')
            ->where('cultural_event_id', $event->id)
            ->exists();

        if ($hasTenant || $hasBooking) {
            return redirect()
                ->route('admin.events.index')
                ->with('error', 'Event tidak dapat dihapus karena sudah memiliki pengajuan tenant atau transaksi tiket.');
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus!');
    }
}
