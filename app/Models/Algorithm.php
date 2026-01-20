<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Algorithm extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'name',
    ];

  public function branches()
{
    return $this->belongsToMany(Branch::class, 'branch_algorithms')
        ->withPivot('weight');
}



}
