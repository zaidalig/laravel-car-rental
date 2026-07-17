<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $query = Rental::with(['vehicle', 'customer', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->input('vehicle_id'));
        }

        $rentals = $query->latest()->paginate(10)->withQueryString();
        $customers = Customer::where('status', 'active')->orderBy('name')->get();
        $vehicles = Vehicle::orderBy('make')->get();

        return view('rentals.index', compact('rentals', 'customers', 'vehicles'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('status', 'available')->orderBy('make')->get();
        $customers = Customer::where('status', 'active')->orderBy('name')->get();

        return view('rentals.create', compact('vehicles', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'customer_id' => 'required|exists:customers,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);

        if (! $vehicle->isAvailable()) {
            return back()->with('error', "Vehicle \"{$vehicle->displayName()}\" is not available.")->withInput();
        }

        $total = Rental::calculateTotal($vehicle->daily_rate, $data['start_date'], $data['end_date']);

        Rental::create($data + [
            'daily_rate' => $vehicle->daily_rate,
            'total' => $total,
            'status' => 'reserved',
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('rentals.index')
            ->with('success', "Rental reserved for \"{$vehicle->displayName()}\".");
    }

    public function activate(Rental $rental)
    {
        if ($rental->status !== 'reserved') {
            return back()->with('error', 'Only reserved rentals can be activated.');
        }

        if (! $rental->vehicle->isAvailable()) {
            return back()->with('error', 'Vehicle is no longer available.');
        }

        $rental->update(['status' => 'active']);
        $rental->vehicle->update(['status' => 'rented']);

        return back()->with('success', "Rental activated for \"{$rental->vehicle->displayName()}\".");
    }

    public function complete(Rental $rental)
    {
        if ($rental->status !== 'active') {
            return back()->with('error', 'Only active rentals can be completed.');
        }

        $rental->update(['status' => 'completed']);
        $rental->vehicle->update(['status' => 'available']);

        return back()->with('success', "Rental completed for \"{$rental->vehicle->displayName()}\".");
    }

    public function cancel(Rental $rental)
    {
        if (! in_array($rental->status, ['reserved', 'active'], true)) {
            return back()->with('error', 'This rental cannot be cancelled.');
        }

        if ($rental->status === 'active') {
            $rental->vehicle->update(['status' => 'available']);
        }

        $rental->update(['status' => 'cancelled']);

        return back()->with('success', 'Rental cancelled.');
    }

    public function destroy(Rental $rental)
    {
        if (! in_array($rental->status, ['completed', 'cancelled'], true)) {
            return back()->with('error', 'Only completed or cancelled rentals can be deleted.');
        }

        $rental->delete();

        return redirect()->route('rentals.index')->with('success', 'Rental record deleted.');
    }
}
