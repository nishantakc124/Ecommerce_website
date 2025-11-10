<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class shop extends Model
{
     protected $fillable=[
            'name',
            'short_description',
            'description',
            'image',
            'title',
            'price',
    ];
    
    /**
     * Cast price to float when retrieved from DB
     */
    protected $casts = [
        'price' => 'float',
    ];
}
