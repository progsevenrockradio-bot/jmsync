<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AgentRevokeCommand extends Command
{
    protected $signature = 'agent:revoke {email} {--token=} {--all}';
    protected $description = 'Revoke API tokens for the ChatGPT agent';
    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        if ($user === null) { $this->error('Agent user not found.'); return self::FAILURE; }
        if ($this->option('all')) { $user->apiTokens()->delete(); $this->info('All tokens revoked.'); return self::SUCCESS; }
        if ($this->option('token')) { return $user->apiTokens()->where('id', $this->option('token'))->delete() ? self::SUCCESS : self::FAILURE; }
        $this->table(['ID','Name','Last used','Expires'], $user->apiTokens()->get(['id','name','last_used_at','expires_at'])->toArray());
        if ($this->confirm('Revoke all of these tokens?')) $user->apiTokens()->delete();
        return self::SUCCESS;
    }
}
