<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User_licenses extends Model
{
    use HasFactory;

    public function usuario()
    {
        return $this->belongsTo(User::class, 'owner');
    }

    public function name()
    {
        return $this->hasOne(Licenses::class, 'type', 'type');
    }
}
