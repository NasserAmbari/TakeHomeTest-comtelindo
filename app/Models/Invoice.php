<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Member;

class Invoice extends Model
{
    protected $fillable = [
            'invoice_number',
            'subtotal',
            'tax',
            'total',
            'status',
            'paid_at',
            'member_id',
        ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
