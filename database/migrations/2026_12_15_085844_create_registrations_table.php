<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {

            $table->id('id_registration');

            $table->unsignedBigInteger('id_workshop');

            $table->string('nama_lengkap');

            $table->string('email');

            $table->string('no_telepon', 20);

            $table->string('instansi')->nullable();

            $table->string('kode_pendaftaran', 30)->unique();

            $table->timestamps();

            // Foreign Key
            $table->foreign('id_workshop')
                ->references('id_workshop')
                ->on('workshops')
                ->cascadeOnDelete();

            // Mencegah pendaftaran ganda
            $table->unique(['id_workshop', 'email']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};