<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Processing extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa.
     * Devem coincidir com os nomes das colunas na sua migration.
     */
    protected $fillable = [
        'sample_id',
        'extraction_type',
        'protocol',
        'volume',
        'concentration',
        'ratio_260_280',
        'lab_notes',
        'user_id'
    ];

    /**
     * Relacionamento: O processamento pertence a uma Amostra.
     */
    public function sample()
    {
        return $this->belongsTo(Sample::class);
    }

    /**
     * Relacionamento: O processamento foi realizado por um Utilizador (Técnico).
     */
    public function technician()
    {
        // Indicamos explicitamente que o model é User, mas o nome da relação é technician
        return $this->belongsTo(User::class, 'user_id');
    }
}