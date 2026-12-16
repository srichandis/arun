<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Procedure extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'title',
        'category',
        'description',
        'icon_type',
        'recovery_time',
        'procedure_time',
        'anesthesia',
        'benefits',
    ];

    protected $casts = [
        'benefits' => 'array',
    ];
}
