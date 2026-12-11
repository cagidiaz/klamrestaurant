<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Menu extends Model
{
    use HasTranslations,HasFactory;
    protected $table = 'menus';

    protected $fillable = [
        'name', 
        'imagecover',
        'attachment', 
        'position', 
        'status'
    ];
    public $translatable = [
        'name', 
        'attachment'
    ];
    protected $casts = [
        'name'=> 'array', 
        'attachment'=> 'array', 
        'status' => 'boolean'
    ];
}
