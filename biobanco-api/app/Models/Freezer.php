<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Freezer extends Model
{
    protected $fillable = ['name', 'code', 'temperature', 'type', 'location', 'description', 'is_active', 'latitude', 'longitude'];

    protected $casts = [
        'is_active'   => 'boolean',
        'temperature' => 'float',
        'latitude'    => 'float',
        'longitude'   => 'float',
    ];

    public function containers()
    {
        return $this->hasMany(Container::class);
    }

    public function structure()
    {
        return $this->hasMany(Container::class)->whereNull('parent_id')->with('children');
    }
}