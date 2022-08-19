<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Owned_vehicles extends Model
{
    use HasFactory;

    protected $primaryKey = 'plate';

    protected $casts = [
        'plate' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'owner');
    }
}
