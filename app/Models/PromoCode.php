<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = ['code','type','value','valid_from','valid_until','max_uses','uses','active'];
    protected function casts(): array
    {
        return ['valid_from' => 'date', 'valid_until' => 'date', 'active' => 'boolean', 'value' => 'decimal:2'];
    }

    public function isUsable(): bool
    {
        if (! $this->active) return false;
        if ($this->valid_from && today()->lt($this->valid_from)) return false;
        if ($this->valid_until && today()->gt($this->valid_until)) return false;
        if ($this->max_uses !== null && $this->uses >= $this->max_uses) return false;
        return true;
    }

    public function discountFor(float $amount): float
    {
        $d = $this->type === 'percent' ? $amount * ((float) $this->value / 100) : (float) $this->value;
        return round(min($d, $amount), 2);
    }
}
