<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;
    // Trait que habilita el uso de notificaciones en este modelo.
    // Nombre de la tabla que este modelo representa en la base de datos.
    protected $table = 'usuarios';
    // Clave primaria personalizada (por defecto Laravel usa "id").
    protected $primaryKey = 'idusuario';
    // Desactiva el manejo automático de las columnas created_at y updated_at.
    public $timestamps = false;
    // Lista de campos que se pueden asignar de forma masiva (mass assignment).
    protected $fillable = [
        'usuario',  // Nombre de usuario
        'email',    // Correo electrónico
        'clave',    // Contraseña (encriptada)
        'rol',      // Rol del usuario (admin, usuario, etc.)
        'estado',   // Estado del usuario (activo/inactivo)
    ];
    // Campos que deben ocultarse cuando el modelo se convierta a array o JSON.
    protected $hidden = [
        'clave',           // Oculta la contraseña para no exponerla
        'remember_token',  // Token usado para recordar sesiones
    ];
    public function getAuthPassword()
    {
        return $this->clave; // Devuelve el valor de la contraseña para autenticación
    }

    public function getRouteKeyName()
    {
        return 'idusuario';
    }

/*
        public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'idusuario', 'idusuario');
    }
*/
    public function getFotoUrlAttribute(): string
    {
        $dir = public_path('img/usuarios');
        $id = $this->idusuario;
        foreach (['jpg', 'jpeg', 'png', 'webp'] AS $ext) {
            $full = "{$dir}/{$id}.{$ext}";
            if (is_file($full)) {
                return asset(("img/usuarios/{$id}.{$ext}"));
            }

        }
        return asset(('img/placeholder-user.png'));
    }

}
?>