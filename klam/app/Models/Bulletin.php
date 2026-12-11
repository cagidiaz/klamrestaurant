<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


class Bulletin extends Model
{
    use HasTranslations,HasFactory;
   protected $table = 'bulletins';

    protected $fillable = [
        'slug', 
        'name', 
        'text', 
        'imagecover',
        'metatitle', 
        'metadescription', 
        'published_at', 
        'status'
    ];
    public $translatable = [
        'slug', 
        'name', 
        'text',
        'metatitle', 
        'metadescription'
    ];
    protected $casts = [
        'slug' => 'array',
        'name'=> 'array', 
        'text'=> 'array',
        'metatitle'=> 'array',
        'metadescription'=> 'array',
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
