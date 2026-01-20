<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Import extends Model
{
    use HasFactory;

    protected $fillable = [

        'product_id',
        'amount',
        'warehouse_id',
        'date',
        'amountOld',
        'production_date'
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
