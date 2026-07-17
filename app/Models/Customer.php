<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use LogsActivity;

    protected $fillable = [
        'customer_code',
        'name',
        'email',
        'phone',
        'license_number',
        'address',
        'status',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
