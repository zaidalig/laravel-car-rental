@extends('layouts.app')@section('title','New Rental')@section('page_title','New Rental')
@section('content')
<div class="card border-0"><div class="card-body p-4"><form method="POST" action="{{ route('rentals.store') }}">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Vehicle</label><select name="vehicle_id" class="form-select" required><option value="">Select vehicle</option>@foreach($vehicles as $v)<option value="{{ $v->id }}" @selected(old('vehicle_id')==$v->id)>{{ $v->displayName() }} — ${{ number_format($v->daily_rate,2) }}/day</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Customer</label><select name="customer_id" class="form-select" required><option value="">Select customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }} ({{ $c->customer_code }})</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date', date('Y-m-d')) }}" required></div>
<div class="col-md-6"><label class="form-label">End Date</label><input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required></div>
</div>
<div class="mt-4"><button class="btn btn-primary rounded-pill">Reserve Rental</button><a href="{{ route('rentals.index') }}" class="btn btn-light rounded-pill ms-2">Cancel</a></div>
</form></div></div>
@endsection
