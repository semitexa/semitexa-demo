<?php

declare(strict_types=1);

namespace App\Console\Command;

use Semitexa\Core\Attribute\AsCommand;
use Semitexa\Core\Tool\AsTool;
use Semitexa\Core\Tool\ToolConfirmation;
use Symfony\Component\Console\Command\Command;

#[AsCommand(name: 'seed:demo-data', description: 'Seed demo data for local environments')]
#[AsTool(
    allowed: 'env::AI_ENABLE_SEED_SKILL::false',
    summary: 'Seed local demo data when the project explicitly allows this skill.',
    useWhen: 'User wants to seed local demo fixtures in a safe non-production context.',
    avoidWhen: 'Production data is involved or the env flag is not enabled.',
    // destructive and not idempotent: the defaults, said out loud
    destructive: true,
    idempotent: false,
    confirmation: ToolConfirmation::Always,
    exposeArguments: ['tenant', 'force'],
)]
final class SeedDemoDataCommand extends Command
{
}
