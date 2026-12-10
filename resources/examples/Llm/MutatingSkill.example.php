<?php

declare(strict_types=1);

namespace App\Console\Command;

use Semitexa\Core\Attribute\AsCommand;
use Semitexa\Core\Tool\AsTool;
use Semitexa\Core\Tool\ToolConfirmation;
use Symfony\Component\Console\Command\Command;

#[AsCommand(name: 'cache:clear', description: 'Clear stale application cache')]
#[AsTool(
    summary: 'Clear stale cache after template or configuration changes.',
    useWhen: 'User asks to flush cache or fix stale rendered output.',
    avoidWhen: 'User asks to rebuild containers or restart Docker.',
    // it deletes compiled templates: destructive, but a second clear changes nothing more
    destructive: true,
    idempotent: true,
    openWorld: false,
    confirmation: ToolConfirmation::Always,
    exposeArguments: ['twig'],
)]
final class CacheClearCommand extends Command
{
}
