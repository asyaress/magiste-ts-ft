<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Buat akun admin baru atau ganti password akun yang sudah ada.
 *   php artisan admin:user
 *   php artisan admin:user --email=admin@ft.unmul.ac.id --name="Admin Prodi"
 */
class CreateAdminUser extends Command
{
    protected $signature = 'admin:user {--email=} {--name=}';

    protected $description = 'Buat akun admin atau reset password admin';

    public function handle(): int
    {
        $email = $this->option('email') ?: $this->ask('Email admin');
        if (Validator::make(['email' => $email], ['email' => 'required|email'])->fails()) {
            $this->error('Email tidak valid.');
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();
        $name = $this->option('name') ?: ($user->name ?? $this->ask('Nama', 'Admin'));

        $password = $this->secret('Password baru (min. 8 karakter, huruf & angka)');
        $confirm = $this->secret('Ulangi password');
        if ($password !== $confirm) {
            $this->error('Password tidak sama.');
            return self::FAILURE;
        }
        $v = Validator::make(['password' => $password], ['password' => ['required', Password::min(8)->letters()->numbers()]]);
        if ($v->fails()) {
            $this->error(implode(' ', $v->errors()->all()));
            return self::FAILURE;
        }

        $user = User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => $password]);
        $this->info(($user->wasRecentlyCreated ? 'Akun admin dibuat: ' : 'Password diperbarui untuk: ') . $email);
        $this->line('Masuk di: ' . url('/admin/login'));

        return self::SUCCESS;
    }
}
