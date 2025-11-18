<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genero extends Model
{
    protected $table = 'generos';
    protected $primaryKey = 'idgenero';
    public $timestamps = false; // desactivar si mi tabla no tiene create_at/update_at

    protected $fillable = ['genero','estado'];

    protected $casts = [
        'estado' => 'integer',
    ];
}
