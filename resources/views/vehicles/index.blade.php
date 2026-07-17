@extends('layouts.app')@section('title','Vehicles')@section('page_title','Vehicles')
@section('content')
<div class="d-flex justify-content-between mb-4"><p class="text-muted mb-0">Fleet inventory.</p><a href="{{ route('vehicles.create') }}" class="btn btn-primary rounded-pill">Add Vehicle</a></div>
<div class="card filter-card border-0 mb-4"><div class="card-body p-3"><form method="GET" class="row g-2 align-items-center">
<div class="col-md-4"><input name="search" class="form-control" placeholder="Search plate, make, model" value="{{ request('search') }}"></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">All Status</option>@foreach(['available','rented','maintenance'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-md-3 d-flex gap-2"><button class="btn btn-dark w-100">Filter</button>@if(request()->anyFilled(['search','status']))<a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary w-100">Clear</a>@endif</div>
</form></div></div>
<div class="card card-table border-0"><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th style="width:56px"></th><th>Plate</th><th>Vehicle</th><th>Year</th><th>Daily Rate</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse($vehicles as $v)
<tr>
<td>@if($v->photo_path)<img src="{{ $v->photoUrl() }}" alt="" class="book-cover-thumb rounded">@else<span class="book-cover-placeholder rounded d-inline-flex align-items-center justify-content-center text-muted"><i class="fa-solid fa-car"></i></span>@endif</td>
<td class="fw-bold">{{ $v->plate }}</td><td><a href="{{ route('vehicles.show',$v) }}" class="fw-bold text-decoration-none">{{ $v->make }} {{ $v->model }}</a></td><td>{{ $v->year }}</td><td>${{ number_format($v->daily_rate,2) }}</td>
<td><span class="badge {{ $v->status==='available'?'bg-success-subtle text-success':($v->status==='rented'?'bg-warning-subtle text-warning':'bg-danger-subtle text-danger') }}">{{ ucfirst($v->status) }}</span></td>
<td class="text-end"><a href="{{ route('vehicles.edit',$v) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a> <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('vehicles.destroy',$v) }}" data-name="{{ $v->displayName() }}"><i class="fa-solid fa-trash"></i></button></td></tr>
@empty<tr><td colspan="7" class="text-center py-4 text-muted">No vehicles found.</td></tr>@endforelse
</tbody></table></div>@if($vehicles->hasPages())<div class="card-footer bg-white">{{ $vehicles->links() }}</div>@endif</div>
@endsection
