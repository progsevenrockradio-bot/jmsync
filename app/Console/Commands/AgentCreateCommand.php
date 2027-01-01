<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class AgentCreateCommand extends Command
{
    protected $signature = 'agent:create {email} {--name=}';
    protected $description = 'Create the ChatGPT agent user (cannot access the admin panel)';
    public function handle(): int
    {
        $email = $this->argument('email');
        if (User::where('email', $email)->exists()) { $this->error("A user with email [{$email}] already exists."); return self::FAILURE; }
        $user = User::create(['name' => $this->option('name') ?: 'ChatGPT Agent', 'email' => $email, 'password' => Str::random(60), 'type' => 'agent']);
        $this->info("Agent user created: {$user->email} (id: {$user->id}).");
        return self::SUCCESS;
    }
}
