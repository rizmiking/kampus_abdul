<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
     protected $fillable = [
        'kode_matkul', 
        'nama_matkul', 
        'sks', 
        'dosen_id', 
        'deskripsi'
    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
    
    public function krs()
    {
        return $this->hasMany(Krs::class, 'mata_kuliah_id');
    }
    
}
