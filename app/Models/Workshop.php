<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    protected $table = 'workshops';

    protected $primaryKey = 'id_workshop';

    protected $fillable = [
        'gambar',
        'tema',
        'pembicara',
        'lokasi',
        'tanggal',
        'penyelenggara',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function registrations()
    {
        return $this->hasMany(
            Registration::class,
            'id_workshop',
            'id_workshop'
        );
    }
}