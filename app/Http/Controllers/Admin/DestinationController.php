<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    // Menampilkan daftar wisata
    public function index()
    {
        $destinations = Destination::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.destinations.index', compact('destinations'));
    }

    // Form tambah wisata
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.destinations.create', compact('categories'));
    }

    // Menyimpan wisata
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:tempat,seni',
            'location' => 'required|string|max:255',
            'ticket_price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('destinations', 'public');
        }

        Destination::create($validated);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Objek wisata berhasil ditambahkan!');
    }

    // Form edit wisata
    public function edit(Destination $destination)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.destinations.edit', compact(
            'destination',
            'categories'
        ));
    }

    // Memperbarui wisata
    public function update(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:tempat,seni',
            'location' => 'required|string|max:255',
            'ticket_price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }

            $validated['image'] = $request->file('image')
                ->store('destinations', 'public');
        }

        $destination->update($validated);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Objek wisata berhasil diperbarui!');
    }

    // Menghapus wisata
    public function destroy(Destination $destination)
    {
        $usedInBooking = DB::table('booking_items')
            ->where('destination_id', $destination->id)
            ->exists();

        $usedInItinerary = DB::table('itinerary_items')
            ->where('destination_id', $destination->id)
            ->exists();

        if ($usedInBooking || $usedInItinerary) {
            return redirect()
                ->route('admin.destinations.index')
                ->with('error', 'Wisata tidak dapat dihapus karena sudah digunakan dalam booking atau itinerary.');
        }

        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Objek wisata berhasil dihapus!');
    }
}
