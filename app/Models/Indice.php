<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Indice extends Model
{
    protected $fillable = [
        'titulo',
        'pagina',
        'livro_id',
        'indice_pai_id'
    ];

    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class, 'livro_id');
    }

    public function indice(): BelongsTo
    {
        return $this->belongsTo(Indice::class, 'indice_pai_id');
    }

    public function subindices(): HasMany
    {
        return $this->hasMany(Indice::class, 'indice_pai_id');
    }
}
