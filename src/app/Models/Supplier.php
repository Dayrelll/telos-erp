<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos em massa (mass assignment)
    protected $fillable = [
        'name',
        'cnpj',
        'cep',
        'address',
        'status',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

}
