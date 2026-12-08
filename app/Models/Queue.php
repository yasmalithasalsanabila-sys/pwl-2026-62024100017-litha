<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    protected $fillable = [
        'registration_id',
        'queue_number',
        'queue_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'queue_date' => 'date',
        ];
    }

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}