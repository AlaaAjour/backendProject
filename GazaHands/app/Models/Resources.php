<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resources extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'quantity',
        'price',
        'unit',
        'image',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}
}
