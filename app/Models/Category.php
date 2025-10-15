<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories'; // Tên bảng
    protected $primaryKey = 'idCategories'; // Khóa chính trong bảng
    public $timestamps = false; // Nếu bảng không có created_at, updated_at

    protected $fillable = [
        'nameCategories',
    ];

    // Một danh mục có thể có nhiều từ điển
    public function dictionaries()
    {
        return $this->hasMany(Dictionary::class, 'idCategories', 'idCategories');
    }
}
