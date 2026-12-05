<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penghunis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kamar_id')
                  ->unique()
                  ->constrained('kamars')
                  ->cascadeOnDelete();
            $table->string('nama_lengkap', 100);
            $table->string('no_hp', 20);
            $table->string('nik', 16)->unique();
            $table->date('tanggal_masuk');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghunis');
    }
};
