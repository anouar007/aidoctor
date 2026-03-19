<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'consultation_id', 'test_name', 'result_file', 'status', 'notes'
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }
}
