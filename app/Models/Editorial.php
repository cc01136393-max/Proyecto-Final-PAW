<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Editorial extends Model
{
    protected $table = 'editoriales';
    protected $primaryKey = 'ideditorial';
    public $timestamps = false; // desactívalo si tu tabla no tiene created_at/updated_at

    protected $fillable = ['editorial', 'estado'];

    protected $casts = [
        'estado' => 'integer',
    ];

    
}
