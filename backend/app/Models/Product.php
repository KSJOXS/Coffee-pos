<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // ຕ້ອງມີແຖວນີ້!
    protected $fillable = ['name', 'price', 'stock', 'image_url', 'category_id'];

    // ສ້າງຄວາມສຳພັນກັບ Category (Option)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
