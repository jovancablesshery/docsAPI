<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Header extends Model
{
    use HasFactory;
    protected $fillable = ['key', 'value', 'description', 'is_auto_generated', 'character_id'];

    public function character()
    {
        return $this->belongsTo(Character::class);
    }
}