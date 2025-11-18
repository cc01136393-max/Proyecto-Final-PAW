<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = "libros";
    protected $primaryKey = "idlibro";
    public $incrementing = true;
    protected $keyType = "int";
    public $timestamps = false;

    protected $fillable = [
        "titulo",
        "genero",
        "ubicacion", 
        "detalle", 
        "estado", 
        "disponibilidad", 
        "fecharegistro",
        "isbn",
        "autor",
        "anio",
        "editorial",
        "ejemplares_total",
        "ejemplares_disponibles",
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'idlibro', 'idlibro');
    }

    public function getFotoUrlAttribute(): string
    {
        $dir = public_path('img/libros');
        $id = $this->idlibro;
        foreach (['jpg', 'jpeg', 'png', 'webp'] AS $ext) {
            $full = "{$dir}/{$id}.{$ext}";
            if (is_file($full)) {
                return asset("img/libros/{$id}.{$ext}");
            }
        }
        return asset('img/planceholder-li.png');
    }
}
