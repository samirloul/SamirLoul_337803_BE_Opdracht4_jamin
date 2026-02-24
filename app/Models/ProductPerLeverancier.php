<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPerLeverancier extends Model
{
    protected $table = 'product_per_leverancier';
    public $timestamps = false;

    public function leverancier()
    {
        return $this->belongsTo(Leverancier::class, 'LeverancierId');
    }
}