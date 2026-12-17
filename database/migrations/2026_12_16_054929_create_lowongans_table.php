
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('perusahaan_id')
                ->constrained('perusahaans')
                ->cascadeOnDelete();

            $table->foreignId('bidang_id')
                ->constrained('bidangs')
                ->restrictOnDelete();

            $table->string('judul_lowongan');
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->string('jenis_pekerjaan', 50);
            $table->string('gaji')->nullable();
            $table->date('tanggal_dibuka');
            $table->date('tanggal_ditutup');
            $table->string('status')->default('aktif')->index();

            $table->timestamps();

            $table->index(['perusahaan_id', 'status']);
            $table->index(['bidang_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongans');
    }
};
