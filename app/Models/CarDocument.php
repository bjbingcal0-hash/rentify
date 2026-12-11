<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarDocument extends Model
{
    protected $fillable = ['car_id','type','number','expires_on','notes'];
    public const TYPES = ['Registration','Insurance','Emission test','Permit','Other'];
    protected function casts(): array { return ['expires_on' => 'date']; }
    public function car(): BelongsTo { return $this->belongsTo(Car::class); }

    public function getDaysLeftAttribute(): int { return (int) today()->diffInDays($this->expires_on, false); }

    /** Newest document per car+type that is expired or expires within $days. */
    public static function attention(int $days = 30)
    {
        return static::with('car')->orderByDesc('expires_on')->get()
            ->unique(fn ($d) => $d->car_id.'|'.$d->type)
            ->filter(fn ($d) => $d->expires_on->lte(today()->addDays($days)))
            ->sortBy('expires_on')->values();
    }
}
