<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;

    protected $table = 'carritos';

    protected $fillable = [
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CarritoItem::class);
    }

    public function total(): float
    {
        return $this->items->sum(function ($item) {
            $precio = $item->productoVariante->producto->precio_oferta
                   ?? $item->productoVariante->producto->precio;
            return $precio * $item->cantidad;
        });
    }
}
