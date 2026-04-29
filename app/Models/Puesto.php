<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puesto extends Model
{
    protected $fillable = ['nombre'];

    public function directorios()
    {
        return $this->hasMany(Directorio::class);
    }
}
