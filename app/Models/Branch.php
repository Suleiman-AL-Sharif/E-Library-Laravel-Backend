<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'supervisor',
        'date',
        'phone',
        'governorate_id'
    ];

    public function supply_planes():HasMany
    {
        return $this->HasMany('supply_planes');
    }

     public function user(){

        return $this->belongsToMany(User::class,'user_branches');
    }

    public function algorithm(){

        return $this->belongsToMany(Algorithm::class,'branch_algorithms');
    }

   public function products()
   {
    return $this->belongsToMany(Product::class, 'product_in_branches')
    ->withPivot(['amount', 'size']);   // ← ضروري
   }

    public function Maintenance():HasMany
    {
        return $this->HasMany('maintenance_requirements');
    }

    public function Support():HasMany
    {
        return $this->HasMany('support_requirements');
    }

      public function governorate():BelongsTo
    {
        return $this->belongsTo('governorates');
    }

      public function corrupted_equipment(){

        return $this->belongsToMany(CorruptedEquipment::class,'corrupted_equipment');
    }

      public function purchase_orders(){

        return $this->belongsToMany(PurchaseOrder::class,'purchase_orders');
    }

    public function equipment()
{
    return $this->belongsToMany( MaintenanceSupportEquipment::class,
        'equipment_in_branches',           // اسم جدول pivot
        'branch_id',                       // FK في جدول pivot
        'equipment_id'                     // FK في جدول pivot
    )->withPivot(['amount']);
}

}
