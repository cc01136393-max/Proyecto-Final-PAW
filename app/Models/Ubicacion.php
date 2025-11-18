<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    protected $table = 'ubicaciones';
    protected $primaryKey = 'idubicacion';
    public $timestamps = false; // desactívalo si tu tabla no tiene created_at/updated_at

    protected $fillable = ['ubicacion', 'estado'];

    protected $casts = [
        'estado' => 'integer',
    ];

    
}
