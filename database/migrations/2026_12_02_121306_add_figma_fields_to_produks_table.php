<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->foreignId('mitra_id')->nullable()->constrained('mitras')->nullOnDelete();
            $table->integer('harga_normal')->nullable();
            $table->time('mulai_pengambilan')->nullable();
            $table->time('batas_pengambilan')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropForeign(['mitra_id']);
            $table->dropColumn(['mitra_id', 'harga_normal', 'mulai_pengambilan', 'batas_pengambilan', 'is_active']);
        });
    }
};