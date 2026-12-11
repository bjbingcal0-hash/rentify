<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceLog extends Model
{
    protected $fillable = ['car_id','type','description','vendor','cost','odometer','serviced_on','next_due_on'];
    public const TYPES = ['Oil change','Tires','Brakes','Battery','General service','Repair','Cleaning','Other'];
    protected function casts(): array { return ['serviced_on' => 'date', 'next_due_on' => 'date', 'cost' => 'decimal:2']; }
    public function car(): BelongsTo { return $this->belongsTo(Car::class); }

    /** Latest log per car+type whose next_due_on is within $days (or overdue). */
    public static function dueSoon(int $days = 14)
    {
        return static::with('car')->orderByDesc('serviced_on')->orderByDesc('id')->get()
            ->unique(fn ($l) => $l->car_id.'|'.$l->type)
            ->filter(fn ($l) => $l->next_due_on && $l->next_due_on->lte(today()->addDays($days)))
            ->sortBy('next_due_on')->values();
    }
}
