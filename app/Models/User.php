<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'type',
        'address',
        'code',
        'iscode',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function warehouse(){

        return $this->belongsToMany(Warehouse::class,'warehouse_users');
    }

     public function branch(){

        return $this->belongsToMany(Branch::class,'user_branches');
    }

    public function supply_planes():HasMany
    {
        return $this->HasMany('supply_planes');
    }

    public function Maintenance():HasMany
    {
        return $this->HasMany('maintenance_requirements');
    }

    public function Support():HasMany
    {
        return $this->HasMany('support_requirements');
    }

     public function maintenance_support_equipment():HasMany
    {
        return $this->HasMany('maintenance_support_equipment');
    }

}
