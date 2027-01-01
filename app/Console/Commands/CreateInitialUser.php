<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class CreateInitialUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ims:create-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an Initial IMS user account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // The Administrator role is created by the seeder.
        // Stop here if it is missing, so no user is saved without a role.
        if (!Role::where('name', 'Administrator')->exists()) {
            $this->error('Roles not found. Run "php artisan db:seed" first.');

            return self::FAILURE;
        }

        $name = $this->ask('Enter your full name');

        // Saved in lowercase because the login form also uses lowercase
        $email = strtolower((string) $this->ask('Enter your email address'));

        $password = $this->secret('Enter your password');

        $confirmation = $this->secret('Confirm your password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], 
        [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:12|confirmed',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $user->assignRole('Administrator');
        $this->info('User created successfully.');

        return self::SUCCESS;
    }
}
