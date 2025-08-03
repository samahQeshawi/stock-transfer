<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model {

    protected $guarded = [];

    public function creator() {

      return $this->belongsTo(Admin::class, 'created_by');
    }

}
