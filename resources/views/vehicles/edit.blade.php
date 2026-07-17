@extends('layouts.app')@section('title','Edit Vehicle')@section('page_title','Edit Vehicle')
@section('content')
<div class="card border-0"><div class="card-body p-4"><form method="POST" action="{{ route('vehicles.update',$vehicle) }}" enctype="multipart/form-data">@csrf @method('PUT')@include('vehicles._form')<div class="mt-4"><button class="btn btn-primary rounded-pill">Update Vehicle</button><a href="{{ route('vehicles.show',$vehicle) }}" class="btn btn-light rounded-pill ms-2">Cancel</a></div></form></div></div>
@endsection
