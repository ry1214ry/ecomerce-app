<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    // use HasFactory;
    // protected $fillable = ['name', 'created_at'];
    // public $timestamps = false;

    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }
    use HasFactory;

    protected $fillable = ['name'];
    public $timestamps = false;

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
}
