<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $table = 'product';
    protected $primaryKey = 'ProductID';
    public $timestamps = false;
    protected $fillable = ['ProductName', 'ProductType', 'Price'];

    // A product requires many materials
    public function materials() {
        return $this->belongsToMany(
            Material::class,
            'product_materials',
            'ProductID',
            'MaterialID'
        )->withPivot('QuantityRequired')->withTimestamps();
    }
}