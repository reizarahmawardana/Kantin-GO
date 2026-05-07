<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'kantin_id', 'name', 'description', 'price',
        'stock', 'photo', 'category', 'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function kantin()
    {
        return $this->belongsTo(Kantin::class);
    }
}