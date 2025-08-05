<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    //
    protected $fillable = ['brand_name', 'brand_image', 'user_id']; // Assuming you want to fill these fields
    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id'); // Assuming user_id is the foreign key in the brands table
    }
}
