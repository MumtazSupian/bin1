<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pembelians', function (Blueprint $table) {
            $table->foreignId('pelanggan_id')->nullable()->after('nama_pelanggan')->constrained('pelanggans')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pembelians', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pelanggan_id');
        });
    }
};