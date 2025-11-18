<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    protected $table = 'autores';
    protected $primaryKey = 'idautor';
    public $timestamps = false; // desactívalo si tu tabla no tiene created_at/updated_at

    protected $fillable = ['autor', 'estado'];

    protected $casts = [
        'estado' => 'integer',
    ];

    
}
