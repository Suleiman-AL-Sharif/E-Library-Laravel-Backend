<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;
    protected $fillable = [
        'equipment_id',
        'value',
        'branch_id',
        'managerConfirm',
        'confirmDate',
        'amount',
        'details',
        'disbursement',
        'note',
    ];
}
