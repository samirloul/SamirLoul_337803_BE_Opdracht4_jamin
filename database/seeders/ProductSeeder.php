<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('product')->insert([
            ['Id'=>1,'Naam'=>'Mintnopjes','Barcode'=>'8719587231278','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>2,'Naam'=>'Schoolkrijt','Barcode'=>'8719587326713','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>3,'Naam'=>'Honingdrop','Barcode'=>'8719587327836','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>4,'Naam'=>'Zure Beren','Barcode'=>'8719587321441','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>5,'Naam'=>'Cola Flesjes','Barcode'=>'8719587321237','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>6,'Naam'=>'Turtles','Barcode'=>'8719587322245','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>7,'Naam'=>'Witte Muizen','Barcode'=>'8719587328256','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>8,'Naam'=>'Reuzen Slangen','Barcode'=>'8719587325641','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>9,'Naam'=>'Zoute Rijen','Barcode'=>'8719587322739','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>10,'Naam'=>'Winegums','Barcode'=>'8719587327527','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>11,'Naam'=>'Drop Munten','Barcode'=>'8719587322345','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>12,'Naam'=>'Kruis Drop','Barcode'=>'8719587322265','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>13,'Naam'=>'Zoute Ruitjes','Barcode'=>'8719587323256','IsActief'=>1,'Opmerking'=>null],
            ['Id'=>14,'Naam'=>'Drop ninja\'s','Barcode'=>'8719587323277','IsActief'=>1,'Opmerking'=>null],
        ]);
    }
}