<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use LogsActivity;

    protected $fillable = [
        'plate',
        'make',
        'model',
        'year',
        'daily_rate',
        'status',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'daily_rate' => 'decimal:2',
        ];
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function photoUrl(): ?string
    {
        return media_url($this->photo_path);
    }

    public function displayName(): string
    {
        return "{$this->year} {$this->make} {$this->model} ({$this->plate})";
    }
}
