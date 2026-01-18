<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->string('nama_barang'); // Contoh: Tenda Dome 4P
        $table->string('merk')->nullable();
        $table->integer('stok');
        $table->decimal('harga_sewa', 10, 0); // Harga per 24 jam
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
