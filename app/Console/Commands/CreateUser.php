<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'createuser';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new user with a random name and email.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $user = User::create([
            'name' => 'Scheduled User '.Str::uuid()->toString(),
            'email' => 'user+'.Str::uuid()->toString().'@example.com',
            'password' => 'password',
        ]);

        $this->info("User {$user->email} created.");

        return self::SUCCESS;
    }
}
