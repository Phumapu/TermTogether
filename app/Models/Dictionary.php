<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dictionary extends Model
{
    protected $table = 'dictionaries';
    protected $fillable = [
        'name',
        'description',
        'user_id',
        'idCategories',
        'is_public',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
        public function terms()
    {
        return $this->hasMany(Term::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'idCategories', 'idCategories');
    }
}