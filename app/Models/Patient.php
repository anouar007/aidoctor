<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'phone', 'cin', 'date_of_birth', 
        'gender', 'address', 'allergies', 'chronic_diseases', 'notes'
    ];

    protected $casts = [
        'allergies' => 'encrypted',
        'chronic_diseases' => 'encrypted',
        'notes' => 'encrypted',
    ];

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
