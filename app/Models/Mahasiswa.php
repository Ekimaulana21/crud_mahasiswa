<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    // kolom yang boleh diisi dari form
    protected $fillable = ['nim', 'email', 'nama', 'jurusan'];
}