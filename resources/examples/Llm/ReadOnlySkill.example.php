<?php

declare(strict_types=1);

namespace App\Console\Command;

use Semitexa\Core\Attribute\AsCommand;
use Semitexa\Core\Tool\AsTool;
use Semitexa\Core\Tool\ToolConfirmation;
use Symfony\Component\Console\Command\Command;

#[AsCommand(name: 'contracts:list', description: 'Inspect DI bindings')]
#[AsTool(
    summary: 'Show active service contract bindings.',
    useWhen: 'User wants to inspect DI wiring or understand which implementation is active.',
    avoidWhen: 'User wants to modify service bindings.',
    readOnly: true,
    openWorld: false,
    confirmation: ToolConfirmation::Never,
    exposeArguments: ['json'],
)]
final class ContractsListCommand extends Command
{
}
