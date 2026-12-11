<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cantante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_artistico',
        'fecha_nacimiento',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function canciones(): HasMany
    {
        return $this->hasMany(Cancion::class, 'cantante_id');
    }
}
