<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'product';
    public $timestamps = false;

    protected $fillable = ['Naam','Barcode','IsActief','Opmerking','DatumAangemaakt','DatumGewijzigd'];

    public function magazijn()
    {
        return $this->hasOne(Magazijn::class, 'ProductId');
    }

    public function allergenen()
    {
        return $this->belongsToMany(Allergeen::class, 'product_per_allergeen', 'ProductId', 'AllergeenId');
    }

    public function leveringen()
    {
        return $this->hasMany(ProductPerLeverancier::class, 'ProductId');
    }
}