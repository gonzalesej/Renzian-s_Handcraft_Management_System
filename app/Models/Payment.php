<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payment';
    protected $primaryKey = 'PaymentID';
    public $timestamps = false;

    protected $fillable = [
        'OrderID',
        'PaymentDate',
        'Amount',
        'AmountDue',
        'AmountPaid',
        'AmountTendered',
        'PaymentMethod',
        'ProofOfPayment',
        'ReferenceNumber',
        'PaymentStatus',
        'is_archived',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'OrderID', 'OrderID');
    }
}