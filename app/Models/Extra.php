<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extra extends Model
{
    protected $fillable = ['name','price','per_day','active'];
    protected function casts(): array { return ['per_day' => 'boolean', 'active' => 'boolean', 'price' => 'decimal:2']; }
}
