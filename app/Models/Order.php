<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'order_number', 'qr_token', 'total_amount',
        'status', 'payment_method', 'payment_status',
        'pickup_time', 'special_instructions', 'pickup_slot'
    ];

    protected $casts = [
        'total_amount'  => 'decimal:2',
        'pickup_time'   => 'datetime',
        'created_at'    => 'datetime',
    ];

    const STATUS_PENDING    = 'pending';
    const STATUS_CONFIRMED  = 'confirmed';
    const STATUS_PREPARING  = 'preparing';
    const STATUS_READY      = 'ready';
    const STATUS_PICKED_UP  = 'picked_up';
    const STATUS_CANCELLED  = 'cancelled';

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'confirmed'  => 'blue',
            'preparing'  => 'yellow',
            'ready'      => 'green',
            'picked_up'  => 'gray',
            'cancelled'  => 'red',
            default      => 'orange',
        };
    }
}