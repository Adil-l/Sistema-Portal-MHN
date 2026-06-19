<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{

    protected $fillable = [
        'name', 
        'type', 
        'patrimony_id', 
        'status', 
        'tech_doc_link', 
        'is_active',
        'notes'
    ];
}