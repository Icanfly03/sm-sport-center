<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $table = 'lapangan';

    protected $fillable = [
        'nama_lapangan',
        'jenis',
        'harga_per_jam',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_jam' => 'decimal:2',
        ];
    }

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'Aktif');
    }
}
