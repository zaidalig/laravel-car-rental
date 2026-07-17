@extends('layouts.app')@section('title','Customers')@section('page_title','Customers')
@section('content')
<div class="d-flex justify-content-between mb-4"><p class="text-muted mb-0">Customer registry.</p><a href="{{ route('customers.create') }}" class="btn btn-primary rounded-pill">Add Customer</a></div>
<div class="card filter-card border-0 mb-4"><div class="card-body p-3"><form method="GET" class="row g-2">
<div class="col-md-4"><input name="search" class="form-control" placeholder="Search name, code, phone" value="{{ request('search') }}"></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">All Status</option>@foreach(['active','inactive'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-md-3 d-flex gap-2"><button class="btn btn-dark w-100">Filter</button>@if(request()->anyFilled(['search','status']))<a href="{{ route('customers.index') }}" class="btn btn-outline-secondary w-100">Clear</a>@endif</div>
</form></div></div>
<div class="card card-table border-0"><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Code</th><th>Name</th><th>Phone</th><th>License</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($customers as $c)
<tr><td>{{ $c->customer_code }}</td><td><a href="{{ route('customers.show',$c) }}" class="fw-bold text-decoration-none">{{ $c->name }}</a></td><td>{{ $c->phone ?? '-' }}</td><td>{{ $c->license_number ?? '-' }}</td><td><span class="badge {{ $c->status==='active'?'bg-success-subtle text-success':'bg-danger-subtle text-danger' }}">{{ ucfirst($c->status) }}</span></td>
<td class="text-end"><a href="{{ route('customers.edit',$c) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a> <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('customers.destroy',$c) }}" data-name="{{ $c->name }}"><i class="fa-solid fa-trash"></i></button></td></tr>
@empty<tr><td colspan="6" class="text-center py-4 text-muted">No customers found.</td></tr>@endforelse
</tbody></table></div>@if($customers->hasPages())<div class="card-footer bg-white">{{ $customers->links() }}</div>@endif</div>
@endsection
