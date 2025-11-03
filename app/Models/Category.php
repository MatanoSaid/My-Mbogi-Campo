<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function sections()
    {
        // Sections reference the category by its slug
        return $this->hasMany(Section::class, 'category_slug', 'slug');
    }
}
