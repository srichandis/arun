<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Condition extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'title',
        'description',
        'image',
        'icon_type',
        'symptoms',
        'treatments',
        'overview',
    ];

    protected $casts = [
        'symptoms' => 'array',
        'treatments' => 'array',
    ];
}
