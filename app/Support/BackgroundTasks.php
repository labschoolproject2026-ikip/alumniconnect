<?php
namespace App\Support;

use App\Models\BroadcastRecipient;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Menjalankan pekerjaan latar belakang tanpa bergantung pada cron job server.
 *
 * Dipanggil setelah respons dikirim ke browser (lihat NotificationController@poll),
 * sehingga pengguna tidak ikut menunggu. Paling banyak berjalan sekali per menit
 * untuk seluruh aplikasi, walaupun banyak pengguna yang sedang membuka website.
 */
class BackgroundTasks
{
    public static function runIfDue(): void
    {
        // Kunci 55 detik: hanya satu permintaan per menit yang memproses antrean
        if (! Cache::add('background-tasks:tick', true, 55)) {
            return;
        }

        // Tidak ada email broadcast yang menunggu -> selesai
        if (! BroadcastRecipient::where('status', 'pending')->exists()) {
            return;
        }

        @set_time_limit(120);
        ignore_user_abort(true);

        try {
            Artisan::call('broadcast:send', ['--limit' => 20]);
        } catch (\Throwable $e) {
            Log::warning('Gagal memproses antrean broadcast: ' . $e->getMessage());
        }
    }
}
