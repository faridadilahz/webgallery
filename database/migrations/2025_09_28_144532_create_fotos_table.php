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
    Schema::create('fotos', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('galery_id');
    $table->string('file');
    $table->string('judul')->nullable();
    $table->timestamps();

    $table->foreign('galery_id')
          ->references('id')->on('galeries')
          ->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};
