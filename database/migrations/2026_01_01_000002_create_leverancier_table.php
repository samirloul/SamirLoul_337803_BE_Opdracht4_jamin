<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leverancier', function (Blueprint $table) {
            $table->id();
            $table->string('Naam', 80);
            $table->string('ContactPersoon', 80);
            $table->string('LeverancierNummer', 20);
            $table->string('Mobiel', 20);

            $table->unsignedBigInteger('ContactId')->nullable();
            $table->foreign('ContactId')->references('id')->on('contact')
                ->nullOnDelete()->cascadeOnUpdate();

            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leverancier');
    }
};