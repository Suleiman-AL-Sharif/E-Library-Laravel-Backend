<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [

        'name',
        'color',
        'category_id',
        'QR_code',
        'description',
        'price',
        'path',
        'expiry_duration'

    ];


    public function warehouses(){

        return $this->belongsToMany(Warehouse::class,'inventories') ->withPivot(['amount', 'size']);;
    }

    public function imports():HasMany
    {
        return $this->HasMany('imports');
    }

    public function exports():HasMany
    {
        return $this->HasMany('exports');
    }

    public function losts():HasMany
    {
        return $this->HasMany('losts');
    }

    public function category()
   {
    return $this->belongsTo(Category::class, 'category_id');
   }


    public function supply_planes():HasMany
    {
        return $this->HasMany('supply_planes');
    }

   public function branches()
  {
    return $this->belongsToMany(Branch::class, 'product_in_branches')
    ->withPivot(['amount', 'size']);
  }




}
