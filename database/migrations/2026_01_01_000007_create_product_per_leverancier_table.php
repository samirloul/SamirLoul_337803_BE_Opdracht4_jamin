<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_per_leverancier', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('LeverancierId');
            $table->unsignedBigInteger('ProductId');

            $table->date('DatumLevering');
            $table->integer('Aantal');
            $table->date('DatumEerstVolgendeLevering')->nullable();

            $table->foreign('LeverancierId')->references('id')->on('leverancier')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('ProductId')->references('id')->on('product')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_per_leverancier');
    }
};