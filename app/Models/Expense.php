<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = ['car_id','user_id','category','description','amount','spent_on'];
    public const CATEGORIES = ['Fuel','Insurance','Registration','Cleaning','Salaries','Rent','Utilities','Marketing','Other'];
    protected function casts(): array { return ['spent_on' => 'date', 'amount' => 'decimal:2']; }
    public function car(): BelongsTo { return $this->belongsTo(Car::class); }
}
