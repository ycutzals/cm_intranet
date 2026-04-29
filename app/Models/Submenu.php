<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submenu extends Model
{

protected $fillable = [
'menu_id',
'nombre',
'url',
'nueva_pestana'
];

public function menu()
{
    return $this->belongsTo(\App\Models\Menu::class);
}

}