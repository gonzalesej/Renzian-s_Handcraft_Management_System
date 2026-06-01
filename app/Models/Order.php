<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'OrderID';
    public $timestamps = false;

    protected $fillable = [
    'CustomerID',
    'OrderDate',
    'Status',
    'TotalAmount',
    'ConfirmedDate',
    'ReadyForDeliveryDate',
    'FulfillmentMethod',
    'Notes',
    'PickupDate',
    'PickupTime',
    'ClaimedDate',
    'ClaimedBy',
    'UpdatedAt',
];
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'CustomerID', 'UserID');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'OrderID', 'OrderID');
    }

    public function details()
    {
        return $this->orderDetails();
    }

    public function workOrder()
    {
        return $this->hasOne(WorkOrder::class, 'OrderID', 'OrderID');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'OrderID', 'OrderID');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'OrderID', 'OrderID');
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class, 'OrderID', 'OrderID');
    }
}