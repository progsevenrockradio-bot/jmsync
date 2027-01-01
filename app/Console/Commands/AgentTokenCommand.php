<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AgentTokenCommand extends Command
{
    public const DEFAULT_ABILITIES = ['posts:read','posts:write','projects:read','projects:write','categories:read','contact-messages:read','contact-messages:write'];
    protected $signature = 'agent:token {email} {--name=} {--abilities=} {--expires=}';
    protected $description = 'Issue a new API token for the ChatGPT agent (shown once)';
    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        if ($user === null) { $this->error('Agent user not found.'); return self::FAILURE; }
        if (! $user->isAgent()) { $this->error('Only agent users may receive API tokens.'); return self::FAILURE; }
        $abilities = $this->option('abilities') ? array_filter(array_map('trim', explode(',', $this->option('abilities')))) : self::DEFAULT_ABILITIES;
        $expiresAt = $this->option('expires') ? \Illuminate\Support\Carbon::parse($this->option('expires')) : null;
        $plain = $user->createApiToken($this->option('name') ?: 'agent-token-'.now()->format('Ymd-His'), $abilities, $expiresAt);
        $this->info('API token created. Store it securely; it will not be shown again.');
        $this->line('Token: '.$plain); $this->line('Abilities: '.implode(', ', $abilities));
        return self::SUCCESS;
    }
}
