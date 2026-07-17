@extends('layouts.app')@section('title','Record Payment')@section('page_title','Record Payment')
@section('content')
<div class="card border-0"><div class="card-body p-4"><form method="POST" action="{{ route('payments.store') }}">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Rental</label><select name="rental_id" class="form-select" required><option value="">Select rental</option>@foreach($rentals as $r)<option value="{{ $r->id }}" @selected(old('rental_id')==$r->id)>{{ $r->vehicle->plate }} — {{ $r->customer->name }} (${{ number_format($r->total,2) }})</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Amount ($)</label><input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required></div>
<div class="col-md-3"><label class="form-label">Method</label><select name="method" class="form-select" required>@foreach(['cash','card','transfer'] as $m)<option value="{{ $m }}" @selected(old('method')===$m)>{{ ucfirst($m) }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Paid At</label><input type="datetime-local" name="paid_at" class="form-control" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" required></div>
</div>
<div class="mt-4"><button class="btn btn-primary rounded-pill">Save Payment</button><a href="{{ route('payments.index') }}" class="btn btn-light rounded-pill ms-2">Cancel</a></div>
</form></div></div>
@endsection
