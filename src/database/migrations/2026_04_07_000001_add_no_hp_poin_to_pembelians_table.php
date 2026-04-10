<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pembelians', function (Blueprint $table) {
            $table->string('no_hp')->nullable()->after('pelanggan_id');
            $table->integer('poin')->default(0)->after('no_hp');
        });
    }

    public function down(): void
    {
        Schema::table('pembelians', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'poin']);
        });
    }
};
