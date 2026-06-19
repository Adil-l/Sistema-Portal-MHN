<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sample extends Model
{
    protected $fillable = [
        'field_code',
        'lab_code',
        'sample_type',
        'sample_type_other',
        'species',
        'sex',
        'age',
        'origin',
        'unidade_tipo',
        'latitude',
        'longitude',
        'provider',
        'collected_at',
        'container_id',
        'location_detail',
        'status',
        'user_id',
        'is_published',
        'public_visibility_settings',
        'species_class',
        'evaluation',
        'image',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'collected_at' => 'date',
        'public_visibility_settings' => 'array',
    ];

    protected $appends = ['full_location', 'sample_type_label'];

    // Relacionamento: Em que slot/caixa está?
    public function container()
    {
        return $this->belongsTo(Container::class);
    }

    // Relacionamento: Quem registou?
    public function collector()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Helper para obter a localização completa (Geleira > Cacifo > Gaveta > Slot)
    public function getFullLocationAttribute()
    {
        $baseLocation = null;

        if ($this->container) {
            $path = collect();
            $current = $this->container;

            while ($current) {
                $path->prepend($current->name);
                $current = $current->parent;
            }

            $baseLocation = ($this->container->freezer->name ?? 'Geleira') . ' | ' . $path->implode(' > ');
        }

        if (!empty($this->location_detail)) {
            return $baseLocation
                ? $baseLocation . ' | ' . $this->location_detail
                : $this->location_detail;
        }

        return $baseLocation ?? 'Não Armazenada';
    }

    public function getSampleTypeLabelAttribute(): string
    {
        if ($this->sample_type === 'Outro' && !empty($this->sample_type_other)) {
            return 'Outro: ' . $this->sample_type_other;
        }

        return $this->sample_type ?: 'Não informado';
    }
}
