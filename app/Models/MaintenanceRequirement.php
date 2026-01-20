<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'UM_id',
        'branch_id',
        'RDate',
        'employeeName',
        'FDate',
        'faultType',
        'description',
        'priority',
        'status',
        'MNote',
    ];


    public function users():BelongsTo
    {
        return $this->belongsTo('users');
    }

    public function branch():BelongsTo
    {
        return $this->belongsTo(Branch::class,'branch_id');
    }

    public function nudges()
    {
     return $this->morphMany(Nudge::class, 'nudgeable');
    }
}
