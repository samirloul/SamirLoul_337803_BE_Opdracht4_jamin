<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('magazijn', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ProductId');
            $table->decimal('VerpakkingsEenheid', 4, 1);
            $table->integer('AantalAanwezig')->nullable();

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
        Schema::dropIfExists('magazijn');
    }
};