<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'phone',
        'email',
        'hospital',
        'preferred_date',
        'preferred_time',
        'condition',
        'notes',
    ];
}
