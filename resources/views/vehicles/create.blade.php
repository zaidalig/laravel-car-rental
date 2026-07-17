@extends('layouts.app')@section('title','Add Vehicle')@section('page_title','Add Vehicle')
@section('content')
<div class="card border-0"><div class="card-body p-4"><form method="POST" action="{{ route('vehicles.store') }}" enctype="multipart/form-data">@csrf@include('vehicles._form')<div class="mt-4"><button class="btn btn-primary rounded-pill">Save Vehicle</button><a href="{{ route('vehicles.index') }}" class="btn btn-light rounded-pill ms-2">Cancel</a></div></form></div></div>
@endsection
