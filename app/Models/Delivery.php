<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model {
    protected $table = 'delivery';
    protected $primaryKey = 'DeliveryID';
    public $timestamps = false;
    protected $fillable = [
        'CustomerID',
        'OrderID',
        'DeliveryType',
        'DeliveryFee',
        'DeliveryStatus',
        'DeliveryDate',
        'Address',
    ];

    public function order() {
        return $this->belongsTo(Order::class, 'OrderID', 'OrderID');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'CustomerID', 'UserID');
    }

    public function orders() {
        return Order::where('OrderID', $this->OrderID)->get();
    }
}