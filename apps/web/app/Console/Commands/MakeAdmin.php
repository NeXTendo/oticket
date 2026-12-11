<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('oticket:make-admin {email}')]
#[Description('Create or update the OTicket administrator login')]
class MakeAdmin extends Command
{
    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->components->error('Enter a valid email address.');

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $name = $this->ask('Admin name', $user->exists ? $user->name : 'OTicket CEO');

        if (! is_string($name) || trim($name) === '') {
            $this->components->error('The admin name cannot be empty.');

            return self::FAILURE;
        }

        $password = $this->secret('Admin password');
        $passwordConfirmation = $this->secret('Confirm admin password');

        if (! is_string($password) || mb_strlen($password) < 12) {
            $this->components->error('The password must be at least 12 characters long.');

            return self::FAILURE;
        }

        if (! is_string($passwordConfirmation) || ! hash_equals($password, $passwordConfirmation)) {
            $this->components->error('The password confirmation does not match.');

            return self::FAILURE;
        }

        $user->fill([
            'name' => trim($name),
            'email' => $email,
            'password' => $password,
        ]);
        $user->forceFill(['is_admin' => true])->save();

        $this->components->info("Administrator login ready for {$user->email}.");

        return self::SUCCESS;
    }
}
