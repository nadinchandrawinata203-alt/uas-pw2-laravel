<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mhs', function (Blueprint $table) {
            $table->string('nim', 20)->primary(); // Menjadikan NIM sebagai Primary Key
            $table->string('nama', 200);
            $table->string('alamat', 200);
            $table->string('prodi', 100);
            $table->string('no_hp', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mhs');
    }
};