<?php

namespace App\Console\Commands;

use App\Models\Domain;
use App\Services\DomainChecker;
use Illuminate\Console\Command;

class CheckDomains extends Command
{
    protected $signature = 'domains:check {--domain_id= : Check specific domain by ID}';
    protected $description = 'Check availability of all active domains that are due for a check';

    public function handle(DomainChecker $checker): int
    {
        $domainId = $this->option('domain_id');

        $query = Domain::with('settings')->where('is_active', true);

        if ($domainId) {
            $query->where('id', $domainId);
        }

        $domains = $query->get();

        if ($domains->isEmpty()) {
            $this->info('No active domains to check.');
            return self::SUCCESS;
        }

        $checked = 0;

        foreach ($domains as $domain) {
            if ($domainId || $domain->needsCheck()) {
                $log = $checker->check($domain);
                $icon = $log->isUp() ? '✓' : '✗';
                $this->line("{$icon} [{$log->status}] {$domain->url} — {$log->response_time}s (HTTP {$log->response_code})");
                $checked++;
            }
        }

        $this->info("Checked {$checked} domain(s).");
        return self::SUCCESS;
    }
}
