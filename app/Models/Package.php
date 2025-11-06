<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Package extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'packages';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'speed',
        'payment_term',
        'price',
        'status',
    ];
}
