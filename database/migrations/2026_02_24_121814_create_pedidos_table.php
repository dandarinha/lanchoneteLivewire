<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('cliente_id')->nullable(false);
            $table->bigInteger('produto_id')->nullable(false);
            $table->dateTime('data_hora')->nullable(false);
            $table->integer('quantidade')->nullable(false);
            $table->string('status');
            $table->string('forma_pagamento')->nullable(false);
            $table->string('valor_total')->nullable(false);
            $table->string('valor_desconto')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
