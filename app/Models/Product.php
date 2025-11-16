<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** 
     * The table associated with the model
     * @var string
    */ 
    protected $table = 'products';



    //
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
        'product_category_id',
    ];
    // relasi tabel products dan product categories
    public function product_category() //nama function tidak sama dengan nama kolom di tabel product categories sehingga code harus lebih spesifik. lebih baik sama 
    {
        return $this -> belongsTo(ProductCategory::class, 'product_category_id'); // 'product_category_id' adalah foreign key dari tabel product categories
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
