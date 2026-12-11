<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Booking extends Model
{
    protected $fillable = ['reference','car_id','customer_id','customer_name','customer_email','customer_phone',
        'license_number','pickup_date','return_date','days','total','status','notes',
        'base_amount','extras_amount','discount_amount','promo_code','extras','late_fee','damage_fee','other_fee',
        'picked_up_at','pickup_odometer','pickup_fuel','pickup_notes',
        'returned_at','return_odometer','return_fuel','return_notes','damage_notes'];

    public const STATUSES = ['pending','confirmed','active','completed','cancelled'];
    public const FUEL_LEVELS = ['Full','3/4','1/2','1/4','Empty'];

    protected function casts(): array
    {
        return ['pickup_date' => 'date', 'return_date' => 'date', 'total' => 'decimal:2', 'extras' => 'array',
            'picked_up_at' => 'datetime', 'returned_at' => 'datetime'];
    }

    public function car(): BelongsTo { return $this->belongsTo(Car::class); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }

    /** Rental total + late/damage/other fees. */
    public function getAmountDueAttribute(): float
    {
        return (float) $this->total + (float) $this->late_fee + (float) $this->damage_fee + (float) $this->other_fee;
    }
    public function getPaidAttribute(): float
    {
        return (float) $this->payments->where('type', 'payment')->sum('amount') - (float) $this->payments->where('type', 'refund')->sum('amount');
    }
    public function getDepositHeldAttribute(): float
    {
        return (float) $this->payments->where('type', 'deposit')->sum('amount') - (float) $this->payments->where('type', 'deposit_refund')->sum('amount');
    }
    public function getBalanceAttribute(): float { return round($this->amount_due - $this->paid, 2); }

    /** Suggested late fee: days past return date x daily rate. */
    public function getSuggestedLateFeeAttribute(): float
    {
        if ($this->status !== 'active' || ! today()->gt($this->return_date)) return 0;
        return (int) $this->return_date->diffInDays(today()) * (float) $this->car->daily_rate;
    }
}
