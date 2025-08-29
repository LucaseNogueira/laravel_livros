<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livro extends Model
{
    protected $fillable = [
        'titulo',
        'usuario_publicador_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_publicador_id');
    }

    public function indices(): HasMany
    {
        return $this->hasMany(Indice::class, 'livro_id');
    }
}
