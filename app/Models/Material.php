<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'material';
    protected $primaryKey = 'MaterialID';
    public $timestamps = false;

    protected $fillable = [
        'MaterialName', 
        'Color', 
        'StockQuantity', 
        'ReorderLevel'
    ];

    // ====================== RELATIONSHIPS ======================

    public function productMaterials()
    {
        return $this->hasMany(ProductMaterial::class, 'MaterialID', 'MaterialID');
    }

    public function materialUsages()
    {
        return $this->hasMany(MaterialUsage::class, 'MaterialID', 'MaterialID');
    }

    // A material is used by many products (BOM)
    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_materials',
            'MaterialID',
            'ProductID'
        )->withPivot('QuantityRequired')->withTimestamps();
    }
}