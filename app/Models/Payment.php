<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['booking_id','user_id','type','amount','method','paid_on','reference','notes'];

    public const TYPES = ['payment' => 'Rental payment', 'deposit' => 'Security deposit received',
        'deposit_refund' => 'Deposit returned', 'refund' => 'Refund of rental payment'];
    public const METHODS = ['Cash','GCash','Maya','Bank transfer','Credit/debit card'];

    protected function casts(): array { return ['paid_on' => 'date', 'amount' => 'decimal:2']; }

    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    /** Net rental income (payments minus refunds) between two Y-m-d dates. Deposits are not income. */
    public static function net(string $from, string $to): float
    {
        $s = static::whereBetween('paid_on', [$from, $to])->selectRaw('type, SUM(amount) as s')->groupBy('type')->pluck('s', 'type');
        return (float) ($s['payment'] ?? 0) - (float) ($s['refund'] ?? 0);
    }
}
