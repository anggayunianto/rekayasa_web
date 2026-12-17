<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Lowongan;

class TutupLowonganKadaluarsa extends Command
{
    protected $signature = 'lowongan:tutup-kadaluarsa';

    protected $description = 'Menutup lowongan yang sudah melewati tanggal penutupan';

    public function handle(): int
    {
        $jumlah = Lowongan::where('status', 'aktif')
            ->whereDate('tanggal_ditutup', '<', now()->toDateString())
            ->update([
                'status' => 'ditutup',
                'updated_at' => now(),
            ]);

        $this->info("$jumlah lowongan berhasil ditutup.");

        return self::SUCCESS;
    }
}
