<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Lost extends Model
{
    use HasFactory;

    protected $fillable = [

        'product',
        'amount',
        'cause',
        'date',
        'warehouse_id',

    ];


    public function products():BelongsTo
    {
        return $this->belongsTo('products');
    }

    public function warehouses():BelongsTo
    {
        return $this->belongsTo('warehouses');
    }
}
