<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'patient_id', 'user_id', 'date', 'symptoms', 'diagnosis', 
        'treatments_performed', 'notes', 'next_visit_date'
    ];

    protected $casts = [
        'date' => 'datetime',
        'next_visit_date' => 'date',
        'symptoms' => 'encrypted',
        'diagnosis' => 'encrypted',
        'notes' => 'encrypted',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function tests()
    {
        return $this->hasMany(Test::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
