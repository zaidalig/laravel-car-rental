@extends('layouts.app')@section('title','Edit Customer')@section('page_title','Edit Customer')
@section('content')
<div class="card border-0"><div class="card-body p-4"><form method="POST" action="{{ route('customers.update',$customer) }}">@csrf @method('PUT')@include('customers._form')<div class="mt-4"><button class="btn btn-primary rounded-pill">Update Customer</button><a href="{{ route('customers.show',$customer) }}" class="btn btn-light rounded-pill ms-2">Cancel</a></div></form></div></div>
@endsection
