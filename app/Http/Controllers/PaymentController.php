<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['rental.vehicle', 'rental.customer']);

        if ($request->filled('rental_id')) {
            $query->where('rental_id', $request->input('rental_id'));
        }

        if ($request->filled('method')) {
            $query->where('method', $request->input('method'));
        }

        $payments = $query->latest('paid_at')->paginate(10)->withQueryString();
        $rentals = Rental::with(['vehicle', 'customer'])->whereIn('status', ['active', 'completed'])->latest()->get();

        return view('payments.index', compact('payments', 'rentals'));
    }

    public function create()
    {
        $rentals = Rental::with(['vehicle', 'customer'])->whereIn('status', ['active', 'completed'])->latest()->get();

        return view('payments.create', compact('rentals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,card,transfer',
            'paid_at' => 'required|date',
        ]);

        Payment::create($data);

        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }
}
