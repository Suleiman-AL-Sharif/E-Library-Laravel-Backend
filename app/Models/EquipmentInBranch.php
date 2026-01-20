<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentInBranch extends Model
{
    use HasFactory;

    protected $fillable = [

        'equipment_id',
        'amount',
        'branch_id',
    ];
}
