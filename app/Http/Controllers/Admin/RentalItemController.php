<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CulturalEvent;
use App\Models\Destination;
use App\Models\RentalItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class RentalItemController extends Controller
{
    public function index(Request $request)
    {
        $items = RentalItem::with(['destination', 'culturalEvent'])
            ->when($request->q, fn ($q, $v) => $q->where(
                fn ($w) => $w->where('name', 'like', "%{$v}%")->orWhere('pickup_location', 'like', "%{$v}%")
            ))
            ->when($request->type, fn ($q, $v) => $q->where('rental_type', $v))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.rentals.index', ['items' => $items, 'types' => RentalItem::TYPES]);
    }

    public function create()
    {
        return view('admin.rentals.form', $this->formData(new RentalItem(['is_active' => true, 'price_unit' => 'hari'])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['photo'] = $this->storePhoto($request);

        RentalItem::create($data);

        return redirect()->route('admin.rentals.index')->with('success', 'Barang sewa berhasil ditambahkan.');
    }

    public function edit(RentalItem $rental)
    {
        return view('admin.rentals.form', $this->formData($rental));
    }

    public function update(Request $request, RentalItem $rental)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $this->deletePhoto($rental->photo);
            $data['photo'] = $this->storePhoto($request);
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($rental->photo);
            $data['photo'] = null;
        }

        $rental->update($data);

        return redirect()->route('admin.rentals.index')->with('success', 'Barang sewa berhasil diperbarui.');
    }

    public function destroy(RentalItem $rental)
    {
        $this->deletePhoto($rental->photo);
        $rental->delete();

        return redirect()->route('admin.rentals.index')->with('success', 'Barang sewa berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function formData(RentalItem $rental): array
    {
        return [
            'rental' => $rental,
            'destinations' => Destination::orderBy('name')->pluck('name', 'id'),
            'events' => CulturalEvent::orderBy('title')->pluck('title', 'id'),
            'types' => RentalItem::TYPES,
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'destination_id' => ['nullable', 'required_without:cultural_event_id', 'exists:destinations,id'],
            'cultural_event_id' => ['nullable', 'required_without:destination_id', 'exists:cultural_events,id'],
            'name' => ['required', 'string', 'max:150'],
            'rental_type' => ['required', 'in:'.implode(',', array_keys(RentalItem::TYPES))],
            'price' => ['required', 'integer', 'min:0'],
            'price_unit' => ['required', 'in:jam,hari'],
            'stock' => ['required', 'integer', 'min:0'],
            'pickup_location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'destination_id.required_without' => 'Pilih objek wisata atau event tempat barang ini disewakan.',
            'cultural_event_id.required_without' => 'Pilih objek wisata atau event tempat barang ini disewakan.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Satu barang hanya terikat ke satu tempat; jika keduanya dipilih, utamakan objek wisata
        if (! empty($data['destination_id'])) {
            $data['cultural_event_id'] = null;
        }

        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);

        return $data;
    }

    private function storePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $file = $request->file('photo');
        $name = Str::uuid().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/rentals'), $name);

        return $name;
    }

    private function deletePhoto(?string $photo): void
    {
        if ($photo) {
            File::delete(public_path('uploads/rentals/'.$photo));
        }
    }
}
