<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leverancier extends Model
{
    protected $table = 'leverancier';
    public $timestamps = false;

    protected $fillable = ['Naam','ContactPersoon','LeverancierNummer','Mobiel','ContactId','IsActief','Opmerking','DatumAangemaakt','DatumGewijzigd'];

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'ContactId');
    }
}