<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [

        'name',
        'phone',
        'governorate_id',
        'description',

    ];


    public function user(){

        return $this->belongsToMany(User::class,'warehouse_users');
    }

    public function products(){

        return $this->belongsToMany(Product::class,'inventories')->withPivot(['amount', 'size']); ;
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

    public function supply_planes():HasMany
    {
        return $this->HasMany('supply_planes');
    }

     public function governorate():BelongsTo
    {
        return $this->belongsTo('governorates');
    }



}
