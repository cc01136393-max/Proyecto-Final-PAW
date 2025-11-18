<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';
    protected $primaryKey = 'idprestamo';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'idlibro',
        'idusuario',
        'estado',
        'fecha_prestamo',
        'fecha_retorno',
        'fecha_devolucion_max',
        'observacion',
    ];
    protected $casts = [
        'idlibro' => 'int',
        'idusuario' => 'int',
        'estado' => 'int',
        'fecha_prestamo' => 'date',
        'fecha_retorno' => 'date',
        'fecha_devolucion_max' => 'date',
    ];

    public function libro()
    {
        return $this->belongsTo(Libro::class, 'idlibro', 'idlibro');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'idusuario', 'idusuario');
    }


}
