<?php

namespace App\Console\Commands;

use App\Support\Sandbox;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('sandbox:prune')]
#[Description('Delete expired API sandboxes')]
class SandboxPrune extends Command
{
    public function handle(Sandbox $sandbox): int
    {
        $removed = $sandbox->prune();
        $this->components->info("Removed {$removed} expired sandbox(es).");

        return self::SUCCESS;
    }
}
