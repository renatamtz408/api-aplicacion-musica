<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cancion extends Model
{
    use HasFactory;
    protected $table = 'canciones';

    protected $fillable = [
        'nombre',
        'cantante_id',
        'duracion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'duracion' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function cantante(): BelongsTo
    {
        return $this->belongsTo(Cantante::class, 'cantante_id');
    }
}