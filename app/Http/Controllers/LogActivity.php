<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;

/**
 * Trait untuk mencatat aktivitas pengguna.
 * Bisa digunakan di controller manapun.
 */
trait LogActivity
{
    /**
     * Mencatat aktivitas pengguna ke dalam database.
     *
     * @param string $aktivitas Deskripsi aktivitas yang dilakukan.
     * @return void
     */
    protected function logActivity(string $aktivitas): void
    {
        try {
            // Pastikan ada user yang login sebelum mencatat
            if (Auth::check()) {
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'aktivitas' => $aktivitas,
                    'ipv4_address' => Request::ip(),
                    'user_agent' => Request::userAgent(),
                ]);
            }
        } catch (\Exception $e) {
            // Jika logging gagal, jangan hentikan aplikasi.
            // Cukup catat errornya ke log Laravel agar bisa ditinjau nanti.
            Log::error('Gagal mencatat aktivitas pengguna: ' . $e->getMessage());
        }
    }
}
