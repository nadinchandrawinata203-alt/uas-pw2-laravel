<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mhs extends Model
{
    use HasFactory;

    protected $table = 'mhs';
    protected $primaryKey = 'nim';
    public $incrementing = false; // Karena NIM berupa string
    protected $keyType = 'string';

    protected $fillable = ['nim', 'nama', 'alamat', 'prodi', 'no_hp'];
}