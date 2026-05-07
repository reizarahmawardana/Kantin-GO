<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'buyer_id', 'kantin_id',
        'total_amount', 'status', 'notes',
    ];

    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }

    public function kantin()
    {
        return $this->belongsTo(Kantin::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}