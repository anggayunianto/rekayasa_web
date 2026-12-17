
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lowongan_id')
                ->constrained('lowongans')
                ->cascadeOnDelete();

            $table->foreignId('pelamar_id')
                ->constrained('pelamars')
                ->cascadeOnDelete();

            $table->date('tanggal_lamaran');
            $table->string('status')->default('menunggu')->index();
            $table->text('catatan')->nullable();

            $table->timestamps();

            // Satu pelamar hanya boleh melamar satu lowongan sekali.
            $table->unique(
                ['lowongan_id', 'pelamar_id'],
                'unique_lamaran_pelamar'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
