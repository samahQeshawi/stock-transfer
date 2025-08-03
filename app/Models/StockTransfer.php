<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class StockTransfer extends Model {

    protected $fillable = [
        'delivery_integration_id', 
        'warehouse_from_id', 
        'warehouse_to_id', 
        'status', 
        'notes', 
        'created_by'
    ];

    public function products() {

      return $this->hasMany(StockTransferProduct::class);

    }

    public function creator() {

      return $this->belongsTo(Admin::class, 'created_by');
    }

}
