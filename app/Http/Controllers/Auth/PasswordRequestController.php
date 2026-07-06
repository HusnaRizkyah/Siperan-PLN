<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\User;
use App\Notifications\GeneralNotification;
use Spatie\Permission\Models\Role;

class PasswordRequestController extends Controller
{
    /**
     * Display the password reset request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nip' => ['required', 'string', 'exists:users,nip'],
        ], [
            'nip.exists' => 'NIP tidak ditemukan atau tidak terdaftar.'
        ]);

        $user = User::where('nip', $request->nip)->first();

        $superadmins = User::role('Superadmin')->get();

        if ($superadmins->isEmpty()) {
            return back()->with('status', 'Sistem tidak dapat menemukan Superadmin untuk memproses permintaan Anda.');
        }

        $title = 'Permintaan Reset Password';
        $message = "User '{$user->nama}' (NIP: {$user->nip}) meminta untuk reset password.";
        $url = route('admin.users.edit', $user->id);
        $icon = 'bi-key';
        $iconColor = 'text-warning';

        foreach ($superadmins as $admin) {
            $admin->notify(new GeneralNotification($title, $message, $url, $icon, $iconColor));
        }

        return redirect()->route('login')->with('status', 'Permintaan reset password Anda telah berhasil dikirim ke Superadmin.');
    }
}