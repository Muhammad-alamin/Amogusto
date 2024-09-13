<?php

namespace App;

use App\Model\Category;
use Illuminate\Database\Eloquent\Model;

class ParentSubCategory extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class, 'parent_category_id', 'id');
    }
}
