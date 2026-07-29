<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $fillable = [
        'name',
        'rarity',
        'base_hp',
        'base_atk',
        'base_def',
        'image_url',
    ];
}
