<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'customer_id',
        'subject',
        'text',
        'status',
        'manager_response_at',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
