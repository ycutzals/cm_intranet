<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Directorio extends Model
{
    use HasFactory;

    protected $fillable = [
        'agencia_id',
        'puesto_id', 
        'nombre',
        'celular',
        'extension',
        'correo',
        'informacion' 
    ];

    //  MOSTRAR 
    public function puesto()
    {
        return $this->belongsTo(Puesto::class);
    }

    public function agencia()
    {
        return $this->belongsTo(Agencia::class);
    }
}
