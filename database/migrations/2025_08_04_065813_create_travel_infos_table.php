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
        Schema::create('travel_infos', function (Blueprint $table) {
            $table->id();
            $table->string('nama_travel');
            $table->text('deskripsi');
            $table->string('no_wa');
            $table->string('foto')->nullable(); // path gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_infos');
    }
};
