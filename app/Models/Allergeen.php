<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Allergeen extends Model
{
    protected $table = 'allergeen';
    public $timestamps = false;

    protected $fillable = ['Naam','Omschrijving','IsActief','Opmerking','DatumAangemaakt','DatumGewijzigd'];

    public function producten()
    {
        return $this->belongsToMany(Product::class, 'product_per_allergeen', 'AllergeenId', 'ProductId');
    }
}