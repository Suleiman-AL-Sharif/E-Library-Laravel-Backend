<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class ProductInBranch extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'product_id',
        'amount',
        'size',
    ];


}
