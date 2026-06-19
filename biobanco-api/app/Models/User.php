<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
// Preparado para a auditoria que você solicitou guardar para depois
use OwenIt\Auditing\Contracts\Auditable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasRoles, HasFactory, Notifiable;// Ativa o rastreio de alterações

    /**
     * Atributos que podem ser preenchidos em massa.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'login',
        'email',
        'password',
        'profile',
        'is_active',
        'expires_at',
    ];

    /**
     * Atributos escondidos em respostas JSON (Segurança).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversão de tipos (Casts).
     * * Definimos is_active como booleano e expires_at como data 
     * para facilitar a manipulação no Frontend.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'expires_at' => 'date:Y-m-d',
        ];
    }

    /**
     * Escopo para retornar apenas utilizadores ativos.
     * Útil para o login no futuro.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}