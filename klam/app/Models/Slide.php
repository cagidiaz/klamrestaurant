<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


class Slide extends Model
{
    use HasTranslations,HasFactory;
   protected $table = 'slides';

    protected $fillable = [
        'image',
        'title',
        'subtitle',
        'text',
        'textlink',
        'link', 
        'position',
        'status'
    ];
    public $translatable = [
        'title',
        'subtitle',
        'text',
        'textlink',
        'link'
    ];
    protected $casts = [
        'title' => 'array',
        'subtitle'=> 'array', 
        'text'=> 'array',
        'textlink'=> 'array',
        'link'=> 'array',
        'status' => 'boolean'
    ];

   



    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */
   

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    
    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */


    /*
    |--------------------------------------------------------------------------
    | ACCESORS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */
}
