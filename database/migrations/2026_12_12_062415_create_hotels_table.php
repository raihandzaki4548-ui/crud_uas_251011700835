<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');
            $table->string('tipe_kamar');
            $table->decimal('harga_per_malam', 12, 2);
            $table->text('fasilitas');
            $table->string('status');
            $table->integer('kapasitas_orang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
