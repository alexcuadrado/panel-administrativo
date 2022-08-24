<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    use HasFactory;

    protected $table = 'billing';

    public $timestamps = false;

    protected $fillable = [
        "identifier",
        "sender",
        "target_type",
        "target",
        "label",
        "amount",
    ];

    public function billSender()
    {
        return $this->belongsTo(User::class, 'sender');
    }

    public function billReceiver()
    {
        return $this->belongsTo(User::class, 'identifier');
    }
}
