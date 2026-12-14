<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Membuat akun administrator ENVYTHANPEDIA';

    public function handle()
    {
        $name = $this->ask('Masukkan nama admin');
        $email = strtolower(trim($this->ask('Masukkan email admin')));

        if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nama atau format email tidak valid.');
            return Command::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Email tersebut sudah terdaftar.');
            return Command::FAILURE;
        }

        $password = $this->secret('Masukkan password admin');

        if (!$password || strlen($password) < 8) {
            $this->error('Password minimal harus 8 karakter.');
            return Command::FAILURE;
        }

        $confirmation = $this->secret('Konfirmasi password');

        if ($password !== $confirmation) {
            $this->error('Konfirmasi password tidak cocok.');
            return Command::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info('Akun Admin ENVYTHANPEDIA berhasil dibuat!');

        return Command::SUCCESS;
    }
}
