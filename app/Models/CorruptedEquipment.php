<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorruptedEquipment extends Model
{
    use HasFactory;

     protected $fillable = [
        'equipment_id',
        'branch_id',
        'amount',
        'description',
    ];

}
