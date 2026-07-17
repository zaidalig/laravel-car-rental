<div class="row g-3">
<div class="col-md-3"><label class="form-label">Customer Code</label><input name="customer_code" class="form-control" value="{{ old('customer_code', $customer->customer_code ?? '') }}" required></div>
<div class="col-md-5"><label class="form-label">Full Name</label><input name="name" class="form-control" value="{{ old('name', $customer->name ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $customer->email ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $customer->phone ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">License Number</label><input name="license_number" class="form-control" value="{{ old('license_number', $customer->license_number ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['active','inactive'] as $s)<option value="{{ $s }}" @selected(old('status', $customer->status ?? 'active')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2">{{ old('address', $customer->address ?? '') }}</textarea></div>
</div>
