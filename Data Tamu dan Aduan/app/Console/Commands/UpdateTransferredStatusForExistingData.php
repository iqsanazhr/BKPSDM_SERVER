<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\KonsultasiOnline;
use App\Models\KonsultasiMessage;

class UpdateTransferredStatusForExistingData extends Command
{
    protected $signature = 'konsultasi:fix-transferred-status';
    protected $description = 'Update status ke transferred untuk permohonan yang memiliki pesan sistem pengalihan';

    public function handle()
    {
        $messages = KonsultasiMessage::where('message', 'like', '%PENANGANAN KONSULTASI DIALIHKAN%')->get();
        $count = 0;

        foreach ($messages as $msg) {
            $konsul = KonsultasiOnline::find($msg->konsultasi_id);
            if ($konsul && $konsul->status !== 'transferred' && $konsul->status !== 'closed') {
                $konsul->update(['status' => 'transferred']);
                $count++;
                $this->info("Tiket {$konsul->kode_tiket} berhasil diubah statusnya menjadi 'transferred'");
            }
        }

        $this->info("Selesai! Total {$count} tiket diperbarui.");
    }
}
