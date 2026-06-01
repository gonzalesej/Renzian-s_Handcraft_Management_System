<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $table = 'workorder';
    protected $primaryKey = 'WorkOrderID';
    public $timestamps = false;

    protected $fillable = [
        'OrderID', 
        'ProductionStatus', 
        'Status', 
        'StartDate', 
        'CompletionDate',
        'Notes',
        'CompletedBy',
        'ActualCompletionDate'
    ];

    // ====================== RELATIONSHIPS ======================

    public function order()
    {
        return $this->belongsTo(Order::class, 'OrderID', 'OrderID');
    }

    public function materialUsages()
    {
        return $this->hasMany(MaterialUsage::class, 'WorkOrderID', 'WorkOrderID');
    }
}