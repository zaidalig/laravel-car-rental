<div class="row g-3">
<div class="col-md-3"><label class="form-label">Plate</label><input name="plate" class="form-control" value="{{ old('plate', $vehicle->plate ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Make</label><input name="make" class="form-control" value="{{ old('make', $vehicle->make ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Model</label><input name="model" class="form-control" value="{{ old('model', $vehicle->model ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Year</label><input type="number" name="year" class="form-control" value="{{ old('year', $vehicle->year ?? date('Y')) }}" required></div>
<div class="col-md-4"><label class="form-label">Daily Rate ($)</label><input type="number" step="0.01" name="daily_rate" class="form-control" value="{{ old('daily_rate', $vehicle->daily_rate ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['available','rented','maintenance'] as $s)<option value="{{ $s }}" @selected(old('status', $vehicle->status ?? 'available')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Photo (optional)</label><input type="file" name="photo" class="form-control" accept="image/*">@if(isset($vehicle) && $vehicle->photo_path)<div class="mt-2"><img src="{{ $vehicle->photoUrl() }}" class="rounded" style="max-height:80px" alt=""></div>@endif</div>
</div>
