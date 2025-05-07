<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = ['nrp', 'nama', 'kelas'];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}