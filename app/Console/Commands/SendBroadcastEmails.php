<?php
namespace App\Console\Commands;

use App\Mail\BroadcastMail;
use App\Models\BroadcastRecipient;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendBroadcastEmails extends Command
{
    protected $signature = 'broadcast:send {--limit=40 : Jumlah maksimal email yang dikirim sekali jalan}';
    protected $description = 'Kirim email broadcast yang masih berstatus pending (dipanggil cron).';

    public function handle(): int
    {
        $limit = max(1, (int) $this->option('limit'));

        $pending = BroadcastRecipient::with('broadcast')
            ->where('status', 'pending')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($pending->isEmpty()) {
            $this->info('Tidak ada email pending.');
            return self::SUCCESS;
        }

        $sent = 0; $failed = 0;
        foreach ($pending as $rec) {
            if (! $rec->broadcast) { $rec->update(['status' => 'failed', 'error' => 'Broadcast induk tidak ditemukan.']); $failed++; continue; }
            try {
                Mail::to($rec->email)->send(new BroadcastMail(
                    judul: $rec->broadcast->subject,
                    isi:   $rec->broadcast->message,
                    nama:  $rec->name ?: 'Alumni',
                ));
                $rec->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);
                $sent++;
            } catch (\Throwable $e) {
                $rec->update(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 250)]);
                $failed++;
            }
        }

        $this->info("Selesai: {$sent} terkirim, {$failed} gagal.");
        return self::SUCCESS;
    }
}
