<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'supplier_id',
        'reference',
        'name',
        'color',
        'price',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
