<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialUsage extends Model
{
    protected $table = 'material_usage';
    protected $primaryKey = 'MaterialUsageID';
    public $timestamps = false;

    protected $fillable = [
        'WorkOrderID',
        'MaterialID',
        'QuantityUsed',
        'Notes'
    ];

    // ====================== RELATIONSHIPS ======================

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'WorkOrderID', 'WorkOrderID');
    }

    public function material()
    {
        return $this->belongsTo(Material::class, 'MaterialID', 'MaterialID');
    }
}