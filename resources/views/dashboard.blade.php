@extends('layouts.app')
@section('title','Dashboard')@section('page_title','Car Rental Dashboard')
@section('content')
<div class="row g-4 mb-4">
@foreach([['Available Cars',$stats['available_vehicles'],'car','success'],['Active Rentals',$stats['active_rentals'],'key','primary'],['Revenue Today','$'.number_format($stats['revenue_today'],2),'dollar-sign','info']] as $s)
<div class="col-md-4"><div class="card stat-card card-{{ $s[3] }} p-3"><div class="d-flex justify-content-between"><div><div class="text-muted small">{{ $s[0] }}</div><h3 class="fw-bold mb-0">{{ $s[1] }}</h3></div><div class="card-icon bg-{{ $s[3] }}-subtle text-{{ $s[3] }}"><i class="fa-solid fa-{{ $s[2] }}"></i></div></div></div></div>
@endforeach
</div>
<div class="row g-4">
<div class="col-lg-6"><div class="card card-table border-0"><div class="card-header bg-white fw-bold">Active Rentals</div><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Vehicle</th><th>Customer</th><th>Start</th><th>End</th></tr></thead><tbody>@forelse($activeRentals as $r)<tr><td>{{ $r->vehicle->displayName() }}</td><td>{{ $r->customer->name }}</td><td>{{ $r->start_date->format('M d, Y') }}</td><td>{{ $r->end_date->format('M d, Y') }}</td></tr>@empty<tr><td colspan="4" class="text-center py-3 text-muted">No active rentals.</td></tr>@endforelse</tbody></table></div></div></div>
<div class="col-lg-6"><div class="card card-table border-0"><div class="card-header bg-white fw-bold">Recent Rentals</div><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Vehicle</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead><tbody>@forelse($recentRentals as $r)<tr><td>{{ $r->vehicle->displayName() }}</td><td>{{ $r->customer->name }}</td><td>${{ number_format($r->total,2) }}</td><td><span class="badge {{ $r->status==='active'?'bg-success-subtle text-success':($r->status==='reserved'?'bg-warning-subtle text-warning':($r->status==='completed'?'bg-primary-subtle text-primary':'bg-danger-subtle text-danger')) }}">{{ ucfirst($r->status) }}</span></td></tr>@empty<tr><td colspan="4" class="text-center py-3 text-muted">No rentals yet.</td></tr>@endforelse</tbody></table></div></div></div>
</div>
@can('manage-users')
<div class="card card-table border-0 mt-4"><div class="card-header bg-white fw-bold">Latest Activity</div><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Action</th><th>Description</th><th>User</th><th>When</th></tr></thead><tbody>@foreach($recentLogs as $log)<tr><td><span class="badge bg-light text-dark border">{{ $log->action }}</span></td><td>{{ $log->description }}</td><td>{{ $log->user?->name ?? 'System' }}</td><td class="text-muted small">{{ $log->created_at->diffForHumans() }}</td></tr>@endforeach</tbody></table></div></div>
@endcan
@endsection
