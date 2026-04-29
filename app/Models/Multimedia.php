<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Actividad;

class Multimedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'tipo',
        'archivo',
        'url',
        'actividad_id' // 👈 IMPORTANTE
    ];

    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }
}