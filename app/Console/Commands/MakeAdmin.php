<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'app:make-admin {email} {--name=}';

    protected $description = 'Create an admin account or grant admin access to an existing user';

    public function handle(): int
    {
        $email = trim($this->argument('email'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Alamat email tidak valid.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user !== null) {
            $user->forceFill(['is_admin' => true])->save();
            $this->info("Akses admin diberikan kepada {$email}. Password tidak diubah.");

            return self::SUCCESS;
        }

        $name = trim((string) ($this->option('name') ?: $this->ask('Nama admin')));

        if ($name === '') {
            $this->error('Nama admin wajib diisi.');

            return self::FAILURE;
        }

        $password = $this->secret('Password admin (minimal 12 karakter)');
        $confirmation = $this->secret('Ulangi password admin');

        if ($password === null || mb_strlen($password) < 12) {
            $this->error('Password harus minimal 12 karakter.');

            return self::FAILURE;
        }

        if ($confirmation === null || ! hash_equals($password, $confirmation)) {
            $this->error('Konfirmasi password tidak cocok.');

            return self::FAILURE;
        }

        $user = new User;
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
        ])->save();

        $this->info("Akun admin {$email} berhasil dibuat.");

        return self::SUCCESS;
    }
}
