<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = ['make','model','year','category','transmission','fuel','seats','color',
        'plate_number','daily_rate','image_path','description','status'];

    public const CATEGORIES = ['Hatchback','Sedan','MPV','SUV','Pickup','Van','EV','Luxury'];

    public function bookings(): HasMany { return $this->hasMany(Booking::class); }
    public function maintenanceLogs(): HasMany { return $this->hasMany(MaintenanceLog::class); }
    public function documents(): HasMany { return $this->hasMany(CarDocument::class); }

    public function getNameAttribute(): string { return "{$this->year} {$this->make} {$this->model}"; }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) return null;
        return str_starts_with($this->image_path, 'http') ? $this->image_path : asset('storage/'.$this->image_path);
    }

    /** Cars with no pending/confirmed/active booking overlapping [from, to). Same-day turnaround is allowed. */
    public function scopeFreeBetween(Builder $q, string $from, string $to): Builder
    {
        return $q->whereDoesntHave('bookings', fn ($b) => $b
            ->whereIn('status', ['pending','confirmed','active'])
            ->where('pickup_date', '<', $to)
            ->where('return_date', '>', $from));
    }
}
