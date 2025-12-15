<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreInfo extends Model
{
    use HasFactory;

    protected $table = 'store_info';

    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'whatsapp',
        'description',
        'banner',
    ];

    public static function getStoreInfo()
    {
        return static::first() ?? new static();
    }
}
