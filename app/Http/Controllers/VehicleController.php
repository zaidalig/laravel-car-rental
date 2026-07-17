<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Services\MediaStorage;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('plate', 'like', "%{$search}%")
                    ->orWhere('make', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $vehicles = $query->latest()->paginate(10)->withQueryString();

        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = MediaStorage::store($request->file('photo'), 'vehicles');
        }

        $vehicle = Vehicle::create($data);

        return redirect()->route('vehicles.index')
            ->with('success', "Vehicle \"{$vehicle->displayName()}\" created.");
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load([
            'rentals' => fn ($q) => $q->with(['customer', 'user'])->latest('start_date')->limit(15),
        ]);

        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $this->validated($request, $vehicle->id);

        if ($request->hasFile('photo')) {
            if ($vehicle->photo_path) {
                MediaStorage::delete($vehicle->photo_path);
            }
            $data['photo_path'] = MediaStorage::store($request->file('photo'), 'vehicles');
        }

        $vehicle->update($data);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', "Vehicle \"{$vehicle->displayName()}\" updated.");
    }

    public function destroy(Vehicle $vehicle)
    {
        $name = $vehicle->displayName();

        if ($vehicle->photo_path) {
            MediaStorage::delete($vehicle->photo_path);
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', "Vehicle \"{$name}\" deleted.");
    }

    private function validated(Request $request, ?int $vehicleId = null): array
    {
        $data = $request->validate([
            'plate' => 'required|string|max:16|unique:vehicles,plate,'.($vehicleId ?? 'NULL'),
            'make' => 'required|string|max:64',
            'model' => 'required|string|max:64',
            'year' => 'required|integer|min:1990|max:'.(date('Y') + 1),
            'daily_rate' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'photo' => 'nullable|image|max:2048',
        ]);

        unset($data['photo']);

        return $data;
    }
}
