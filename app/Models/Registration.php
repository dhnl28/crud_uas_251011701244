<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $table = 'registrations';

    protected $primaryKey = 'id_registration';

    protected $fillable = [
        'id_workshop',
        'nama_lengkap',
        'email',
        'no_telepon',
        'instansi',
        'kode_pendaftaran',
    ];

    public function workshop()
    {
        return $this->belongsTo(
            Workshop::class,
            'id_workshop',
            'id_workshop'
        );
    }
}