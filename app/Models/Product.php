<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Product extends Model {

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock_quantity',
        'status',
        'image',
        'barcode',
    ];

    public function creator() {

      return $this->belongsTo(Admin::class, 'created_by');
    }

}
