<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_per_allergeen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ProductId');
            $table->unsignedBigInteger('AllergeenId');

            $table->foreign('ProductId')->references('id')->on('product')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('AllergeenId')->references('id')->on('allergeen')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['ProductId', 'AllergeenId']);

            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_per_allergeen');
    }
};