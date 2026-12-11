<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = ['user_id','action','description','subject_type','subject_id'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public static function record(string $action, string $description, ?Model $subject = null): void
    {
        static::create([
            'user_id' => auth()->id(), 'action' => $action, 'description' => mb_substr($description, 0, 500),
            'subject_type' => $subject ? $subject::class : null, 'subject_id' => $subject?->getKey(),
        ]);
    }
}
