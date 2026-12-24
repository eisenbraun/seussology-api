<?php

namespace App\Console\Commands;

use App\Support\Sandbox;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('sandbox:template')]
#[Description('Rebuild the seeded database that new API sandboxes are copied from')]
class SandboxTemplate extends Command
{
    public function handle(Sandbox $sandbox): int
    {
        $sandbox->ensureTemplate(rebuild: true);
        $this->components->info("Sandbox template built at [{$sandbox->templatePath()}].");

        return self::SUCCESS;
    }
}
