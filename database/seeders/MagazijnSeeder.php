<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MagazijnSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('magazijn')->insert([
            ['Id'=>1,'ProductId'=>1,'VerpakkingsEenheid'=>5.0,'AantalAanwezig'=>453,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>2,'ProductId'=>2,'VerpakkingsEenheid'=>2.5,'AantalAanwezig'=>400,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>3,'ProductId'=>3,'VerpakkingsEenheid'=>5.0,'AantalAanwezig'=>1,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>4,'ProductId'=>4,'VerpakkingsEenheid'=>1.0,'AantalAanwezig'=>800,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>5,'ProductId'=>5,'VerpakkingsEenheid'=>3.0,'AantalAanwezig'=>234,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>6,'ProductId'=>6,'VerpakkingsEenheid'=>2.0,'AantalAanwezig'=>345,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>7,'ProductId'=>7,'VerpakkingsEenheid'=>1.0,'AantalAanwezig'=>795,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>8,'ProductId'=>8,'VerpakkingsEenheid'=>10.0,'AantalAanwezig'=>233,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>9,'ProductId'=>9,'VerpakkingsEenheid'=>2.5,'AantalAanwezig'=>123,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>10,'ProductId'=>10,'VerpakkingsEenheid'=>3.0,'AantalAanwezig'=>null,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>11,'ProductId'=>11,'VerpakkingsEenheid'=>2.0,'AantalAanwezig'=>367,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>12,'ProductId'=>12,'VerpakkingsEenheid'=>1.0,'AantalAanwezig'=>467,'IsActief'=>1,'Opmerking'=>null],
            ['Id'=>13,'ProductId'=>13,'VerpakkingsEenheid'=>5.0,'AantalAanwezig'=>20,'IsActief'=>1,'Opmerking'=>null],
        ]);
    }
}