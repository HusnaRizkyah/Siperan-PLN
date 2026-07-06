<?php

use App\Models\Jabatan;
use App\Models\User;
use App\Notifications\GeneralNotification;
use Illuminate\Support\Facades\Notification;

if (!function_exists('sendNotificationToJabatan')) {

    // function sendNotificationToJabatan(string $namaJabatan, string $title, string $message, string $url = null, string $icon = 'bi-info-circle', string $iconColor = 'text-primary')
    function sendNotificationToJabatan($jabatanName, $title, $message, $url)
    {
        // $jabatan = Jabatan::where('nama_jabatan', $namaJabatan)->first();
        // if ($jabatan) {
        //     $users = User::where('jabatan_id', $jabatan->id)->get();
        //     foreach ($users as $user) {
        //         $user->notify(new GeneralNotification($title, $message, $url, $icon, $iconColor));
        //     }
        // }
        $users = User::whereHas('jabatan', function ($query) use ($jabatanName) {
            $query->where('nama_jabatan', $jabatanName);
        })->get();

        foreach ($users as $user) {
            Notification::send($user, new GeneralNotification($title, $message, $url));
        }
    }
}

if (!function_exists('getUsulanStatusClass')) {

    function getUsulanStatusClass($status)
    {
        switch ($status) {

            case \App\Models\Usulan::STATUS_VERIFIKASI_ULP:
                return 'bg-primary';

            case \App\Models\Usulan::STATUS_DIKEMBALIKAN_ULP:
                return 'bg-warning text-dark';

            case \App\Models\Usulan::STATUS_PROSES_PERENCANAAN:
                return 'bg-primary';

            case 'Selesai':
                return 'bg-success';

            default:
                return 'bg-primary';
        }
    }
}

if (!function_exists('sendNotificationToUser')) {
    /**
     * Kirim notifikasi ke satu user spesifik.
     */
    function sendNotificationToUser(User $user, string $title, string $message, string $url = null, string $icon = 'bi-info-circle', string $iconColor = 'text-primary')
    {
        $user->notify(new GeneralNotification($title, $message, $url, $icon, $iconColor));
    }
}

if (!function_exists('sendNotificationToUnit')) {
    function sendNotificationToUnit($unitNames, $title, $message, $url)
    {
        \Illuminate\Support\Facades\Log::info('Attempting to send notification to units', [
            'units' => $unitNames,
        ]);

        $users = User::whereHas('unit', function ($query) use ($unitNames) {
            $query->whereIn('nama_unit', (array)$unitNames);
        })->get();

        \Illuminate\Support\Facades\Log::info('Found users for notification', [
            'units' => $unitNames,
            'user_count' => $users->count(),
            'user_ids' => $users->pluck('id')->toArray(),
        ]);

        foreach ($users as $user) {
            $user->notify(new GeneralNotification($title, $message, $url));
        }
    }
}