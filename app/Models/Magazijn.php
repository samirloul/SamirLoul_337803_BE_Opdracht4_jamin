<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Magazijn extends Model
{
    protected $table = 'magazijn';
    public $timestamps = false;

    protected $fillable = ['ProductId','VerpakkingsEenheid','AantalAanwezig','IsActief','Opmerking','DatumAangemaakt','DatumGewijzigd'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'ProductId');
    }
}