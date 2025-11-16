<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    /** 
     * The table associated with the model
     * @var string
    */ 
    protected $table = 'product_categories';

    //
    protected $fillable = ['name', 'description'];

    public function products()
    {
        return $this -> hasMany(Product::class, 'product_category_id');
    }
}
