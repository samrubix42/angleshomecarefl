<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('admin:create {--name= : Full name} {--email= : Login email} {--password= : Password (prompted if omitted)}')]
#[Description('Create an admin user, or promote and reset the password of an existing one')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $name = $this->option('name') ?: text('Name', default: 'Administrator', required: true);
        $email = $this->option('email') ?: text('Email', required: true);
        $password = $this->option('password') ?: password('Password', required: true);

        $validator = Validator::make(
            compact('name', 'email', 'password'),
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', Password::defaults()],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => strtolower($email)]);
        $existed = $user->exists;

        $user->name = $name;
        $user->password = $password;
        $user->is_admin = true;
        $user->save();

        $this->components->info($existed
            ? "Existing user {$user->email} is now an admin and the password was updated."
            : "Admin {$user->email} created. Log in at ".route('admin.login'));

        return self::SUCCESS;
    }
}
