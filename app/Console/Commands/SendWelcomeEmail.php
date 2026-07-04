<?php

namespace App\Console\Commands;

use App\Mail\ActiveUserMail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:welcome';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send welcome email to users';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $user = User::first();

        if (! $user) {
            $this->warn('No users found. Welcome email was not sent.');

            return self::FAILURE;
        }

        Mail::to($user->email)->send(new ActiveUserMail($user));

        $this->info('Welcome email sent successfully!');

        return self::SUCCESS;
    }
}
