<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pembelians', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pelanggan');
        $table->date('tanggal_pembelian');
        $table->bigInteger('total_harga');
        $table->string('dibuat_oleh');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelians');
    }
};
