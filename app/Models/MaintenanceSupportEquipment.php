<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class MaintenanceSupportEquipment extends Model
{
    use HasFactory;

      protected $fillable = [

        'user_id',
        'type',
        'description',
        'name',
    ];

      public function users():BelongsTo
    {
        return $this->belongsTo('users');
    }

      public function corrupted_equipment(){

        return $this->belongsToMany(CorruptedEquipment::class,'corrupted_equipment');
    }

      public function purchase_orders(){

        return $this->belongsToMany(PurchaseOrder::class,'purchase_orders');
    }

     public function branches()
{
    return $this->belongsToMany(
        Branch::class,
        'equipment_in_branches',           // اسم جدول pivot
        'equipment_id',                    // FK في جدول pivot
        'branch_id'                        // FK في جدول pivot
    )->withPivot(['amount']);
}

    public function accessInfo()
    {
        return $this->hasOne(EquipmentAccessInfo::class, 'equipment_id');
    }

}
