@extends('layouts.app')@section('title','Add Customer')@section('page_title','Add Customer')
@section('content')
<div class="card border-0"><div class="card-body p-4"><form method="POST" action="{{ route('customers.store') }}">@csrf@include('customers._form')<div class="mt-4"><button class="btn btn-primary rounded-pill">Save Customer</button><a href="{{ route('customers.index') }}" class="btn btn-light rounded-pill ms-2">Cancel</a></div></form></div></div>
@endsection
