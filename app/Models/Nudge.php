<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nudge extends Model
{
    use HasFactory;

      protected $fillable = [
        'user_id',
         'note'
        ];

    public function nudgeable()
    {
        return $this->morphTo();
    }
}
