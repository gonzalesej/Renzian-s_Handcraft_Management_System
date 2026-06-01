<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model {
    protected $table = 'customer';
    protected $primaryKey = 'UserID';
    public $timestamps = false;
    protected $fillable = ['UserID', 'Name', 'ContactNumber', 'MessengerAccount', 'Address'];

    public function user() {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
}