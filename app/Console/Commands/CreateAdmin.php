<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin {--name= : Admin display name} {--email= : Admin email address}';

    protected $description = 'Create the first administrator using a hidden password prompt';

    public function handle(): int
    {
        $adminRole = Role::findOrCreate('admin', 'web');

        if (User::role('admin')->exists()) {
            $this->error('An administrator already exists. No account was created.');

            return self::FAILURE;
        }

        $name = $this->option('name') ?? $this->ask('Admin name');
        $email = strtolower(trim($this->option('email') ?? $this->ask('Admin email')));
        $password = $this->secret('Password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $user->assignRole($adminRole);

        $this->info("Administrator account created for {$email}.");

        return self::SUCCESS;
    }
}
