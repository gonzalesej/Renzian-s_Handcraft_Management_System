<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIn extends Model {
    protected $table = 'stock_ins';

    protected $fillable = [
        'material_id',
        'material_name',
        'quantity',
        'note',
    ];

    public function material() {
        return $this->belongsTo(Material::class, 'material_id', 'MaterialID');
    }
}
