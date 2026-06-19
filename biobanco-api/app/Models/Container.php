<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Container extends Model
{
    protected $fillable = ['freezer_id', 'parent_id', 'name', 'category'];

    // Relacionamento com a Geleira
    public function freezer(): BelongsTo
    {
        return $this->belongsTo(Freezer::class);
    }

    // Relacionamento com o Container Pai (ex: uma Gaveta sabe qual é o seu Cacifo)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Container::class, 'parent_id');
    }

    // Relacionamento com os Filhos (ex: um Cacifo sabe as Gavetas que tem)
    public function children(): HasMany
    {
        return $this->hasMany(Container::class, 'parent_id');
    }

    // Relacionamento com as Amostras (Importante para o front saber se está cheio)
    public function samples(): HasMany
    {
        return $this->hasMany(Sample::class);
    }
}