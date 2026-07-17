<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('customer_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $customer = Customer::create($data);

        return redirect()->route('customers.index')
            ->with('success', "Customer \"{$customer->name}\" created.");
    }

    public function show(Customer $customer)
    {
        $activeRentals = $customer->rentals()->with('vehicle')->where('status', 'active')->latest('start_date')->get();
        $pastRentals = $customer->rentals()->with('vehicle')->whereIn('status', ['completed', 'cancelled'])->latest('end_date')->limit(15)->get();

        return view('customers.show', compact('customer', 'activeRentals', 'pastRentals'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $this->validated($request, $customer->id);
        $customer->update($data);

        return redirect()->route('customers.show', $customer)
            ->with('success', "Customer \"{$customer->name}\" updated.");
    }

    public function destroy(Customer $customer)
    {
        $name = $customer->name;
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', "Customer \"{$name}\" deleted.");
    }

    private function validated(Request $request, ?int $customerId = null): array
    {
        return $request->validate([
            'customer_code' => 'required|string|max:32|unique:customers,customer_code,'.($customerId ?? 'NULL'),
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:32',
            'license_number' => 'nullable|string|max:64',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);
    }
}
