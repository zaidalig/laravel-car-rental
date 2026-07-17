@extends('layouts.app')@section('title','Payments')@section('page_title','Payments')
@section('content')
<div class="d-flex justify-content-between mb-4"><p class="text-muted mb-0">Rental payment records.</p><a href="{{ route('payments.create') }}" class="btn btn-primary rounded-pill">Record Payment</a></div>
<div class="card filter-card border-0 mb-4"><div class="card-body p-3"><form method="GET" class="row g-2">
<div class="col-md-4"><select name="rental_id" class="form-select"><option value="">All Rentals</option>@foreach($rentals as $r)<option value="{{ $r->id }}" @selected(request('rental_id')==$r->id)>{{ $r->vehicle->plate }} — {{ $r->customer->name }}</option>@endforeach</select></div>
<div class="col-md-3"><select name="method" class="form-select"><option value="">All Methods</option>@foreach(['cash','card','transfer'] as $m)<option value="{{ $m }}" @selected(request('method')===$m)>{{ ucfirst($m) }}</option>@endforeach</select></div>
<div class="col-md-3 d-flex gap-2"><button class="btn btn-dark w-100">Filter</button>@if(request()->anyFilled(['rental_id','method']))<a href="{{ route('payments.index') }}" class="btn btn-outline-secondary w-100">Clear</a>@endif</div>
</form></div></div>
<div class="card card-table border-0"><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Rental</th><th>Customer</th><th>Amount</th><th>Method</th><th>Paid At</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($payments as $p)
<tr><td>{{ $p->rental->vehicle->plate }}</td><td>{{ $p->rental->customer->name }}</td><td class="fw-bold">${{ number_format($p->amount,2) }}</td><td><span class="badge bg-light text-dark border">{{ ucfirst($p->method) }}</span></td><td>{{ $p->paid_at->format('M d, Y H:i') }}</td>
<td class="text-end"><button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('payments.destroy',$p) }}" data-name="payment of ${{ number_format($p->amount,2) }}"><i class="fa-solid fa-trash"></i></button></td></tr>
@empty<tr><td colspan="6" class="text-center py-4 text-muted">No payments found.</td></tr>@endforelse
</tbody></table></div>@if($payments->hasPages())<div class="card-footer bg-white">{{ $payments->links() }}</div>@endif</div>
@endsection
