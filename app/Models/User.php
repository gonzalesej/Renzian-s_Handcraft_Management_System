<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    protected $table = 'user';
    protected $primaryKey = 'UserID';
    public $timestamps = false;

    protected $fillable = ['UserName', 'Password', 'UserType', 'Email'];
    protected $hidden = ['Password'];

    public function getAuthPassword() {
        return $this->Password;
    }
}