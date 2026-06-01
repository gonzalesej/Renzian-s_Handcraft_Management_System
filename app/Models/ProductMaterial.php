<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductMaterial extends Model
{
    protected $table = 'productmaterial';
    protected $primaryKey = 'ProductMaterialID';
    public $timestamps = false;

    protected $fillable = [
        'ProductID', 
        'MaterialID', 
        'QuantityUsed',
        'Unit'
    ];

    // ====================== RELATIONSHIPS ======================

    public function product()
    {
        return $this->belongsTo(Product::class, 'ProductID', 'ProductID');
    }

    public function material()
    {
        return $this->belongsTo(Material::class, 'MaterialID', 'MaterialID');
    }
}