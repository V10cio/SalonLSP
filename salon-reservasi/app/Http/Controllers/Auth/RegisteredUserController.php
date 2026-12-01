<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Support\WhatsApp;
use App\Models\Notifikasi;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'no_hp' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid. Contoh: 081234567890.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan',
            'status_akun' => 'menunggu',
        ]);

        event(new Registered($user));

        $pesanWa = 'Halo Admin ' . config('app.name') . ",\n\n" .
            "Saya baru mendaftar akun:\n" .
            "• Nama: {$user->name}\n" .
            "• Email: {$user->email}\n" .
            "• No. HP: {$user->no_hp}\n\n" .
            'Mohon akun saya diverifikasi. Terima kasih.';

        $wa = WhatsApp::notif(
            'Pendaftaran berhasil',
            'Agar akun cepat diverifikasi, kirim pesan konfirmasi ke admin lewat WhatsApp.',
            WhatsApp::keAdmin($pesanWa),
            'Kirim ke Admin via WhatsApp'
        );

        Notifikasi::kirimKeAdmin(
    'Pendaftaran akun baru',
    "{$user->name} ({$user->email}) menunggu verifikasi.",
    route('admin.akun.index', [], false)
);

        $redirect = redirect()->route('status-pendaftaran', ['email' => $user->email]);

        return $wa
            ? $redirect->with('wa', $wa)
            : $redirect->with('success', 'Pendaftaran berhasil. Mohon tunggu verifikasi dari admin.');
    }
}
