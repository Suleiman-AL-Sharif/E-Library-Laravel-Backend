<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class BranchAlgorithm extends Model
{
    use HasFactory;


    protected $fillable = [
        'algorithm_id',
        'branch_id',
        'weight',

    ];

   
}
