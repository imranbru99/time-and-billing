<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeBill extends Model
{
    protected $table = 'time_bills';

    protected $fillable = ['client', 'hours', 'rate', 'billed'];

    protected $casts = ['hours' => 'decimal:2', 'rate' => 'decimal:2', 'billed' => 'boolean'];
}
