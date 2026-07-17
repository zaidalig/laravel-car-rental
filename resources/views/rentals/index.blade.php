@extends('layouts.app')@section('title','Rentals')@section('page_title','Rentals')
@section('content')
<div class="d-flex justify-content-between mb-4"><p class="text-muted mb-0">Manage vehicle rentals.</p><a href="{{ route('rentals.create') }}" class="btn btn-primary rounded-pill">New Rental</a></div>
<div class="card filter-card border-0 mb-4"><div class="card-body p-3"><form method="GET" class="row g-2">
<div class="col-md-3"><select name="status" class="form-select"><option value="">All Statuses</option>@foreach(['reserved','active','completed','cancelled'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-md-3"><select name="customer_id" class="form-select"><option value="">All Customers</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(request('customer_id')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
<div class="col-md-3"><select name="vehicle_id" class="form-select"><option value="">All Vehicles</option>@foreach($vehicles as $v)<option value="{{ $v->id }}" @selected(request('vehicle_id')==$v->id)>{{ $v->displayName() }}</option>@endforeach</select></div>
<div class="col-md-3 d-flex gap-2"><button class="btn btn-dark w-100">Filter</button>@if(request()->anyFilled(['status','customer_id','vehicle_id']))<a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary w-100">Clear</a>@endif</div>
</form></div></div>
<div class="card card-table border-0"><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Vehicle</th><th>Customer</th><th>Start</th><th>End</th><th>Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($rentals as $rental)
<tr><td class="fw-bold">{{ $rental->vehicle->displayName() }}</td><td>{{ $rental->customer->name }}</td><td>{{ $rental->start_date->format('M d, Y') }}</td><td>{{ $rental->end_date->format('M d, Y') }}</td><td>${{ number_format($rental->total,2) }}</td>
<td><span class="badge {{ $rental->status==='active'?'bg-success-subtle text-success':($rental->status==='reserved'?'bg-warning-subtle text-warning':($rental->status==='completed'?'bg-primary-subtle text-primary':'bg-danger-subtle text-danger')) }}">{{ ucfirst($rental->status) }}</span></td>
<td class="text-end">
@if($rental->status==='reserved')
<form method="POST" action="{{ route('rentals.activate',$rental) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-success" title="Activate"><i class="fa-solid fa-play"></i> Activate</button></form>
<form method="POST" action="{{ route('rentals.cancel',$rental) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-warning" title="Cancel"><i class="fa-solid fa-ban"></i></button></form>
@elseif($rental->status==='active')
<form method="POST" action="{{ route('rentals.complete',$rental) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-success" title="Complete"><i class="fa-solid fa-check"></i> Complete</button></form>
<form method="POST" action="{{ route('rentals.cancel',$rental) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-warning" title="Cancel"><i class="fa-solid fa-ban"></i></button></form>
@else
<button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('rentals.destroy',$rental) }}" data-name="rental of {{ $rental->vehicle->plate }}"><i class="fa-solid fa-trash"></i></button>
@endif
</td></tr>
@empty<tr><td colspan="7" class="text-center py-4 text-muted">No rentals found.</td></tr>@endforelse
</tbody></table></div>@if($rentals->hasPages())<div class="card-footer bg-white">{{ $rentals->links() }}</div>@endif</div>
@endsection
