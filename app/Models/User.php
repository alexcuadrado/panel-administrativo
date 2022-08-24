<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Billing;
use App\Models\User_licenses;
use App\Models\Owned_vehicles;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombresteam',
        'password',
    ];

    protected $primaryKey = 'identifier';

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
        'identifier' => 'string'
    ];

    public function vehicles()
    {
        return $this->hasMany(Owned_vehicles::class, 'owner');
    }

    public function licenses()
    {
        return $this->hasMany(User_licenses::class, 'owner');
    }

    public function billings()
    {
        return $this->hasMany(Billing::class, 'identifier');
    }

    public function isAdmin()
    {
        return $this->group == 'admin' || $this->isDev();
    }

    public function isDev()
    {
        return $this->group == 'dev';
    }
}
