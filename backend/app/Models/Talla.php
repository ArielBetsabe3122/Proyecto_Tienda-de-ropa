<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Talla extends Model
{
    use HasFactory;

    protected $table = 'tallas';

    protected $fillable = [
        'nombre',
        'orden',
    ];

    public function variantes()
    {
        return $this->hasMany(ProductoVariante::class);
    }
}
