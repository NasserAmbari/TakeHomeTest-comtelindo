<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Membership;
use App\Models\Invoice;

class Member extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
        'join_date',
        'status',
        'expired_membership',
        'membership_id',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    public function invoices(){
        return $this->hasMany(Invoice::class);
    }
}
