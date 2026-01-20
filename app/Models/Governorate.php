<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Governorate extends Model
{
    use HasFactory;

      public function warehouse():HasMany
    {
        return $this->HasMany('warehouses');
    }

       public function branch():HasMany
    {
        return $this->HasMany('branches');
    }
}
