<?php

declare(strict_types=1);

namespace Semitexa\Demo\Application\Handler\PayloadHandler\Llm;

use Semitexa\Core\Attribute\AsPayloadHandler;
use Semitexa\Core\Attribute\InjectAsReadonly;
use Semitexa\Core\Contract\TypedHandlerInterface;
use Semitexa\Demo\Application\Service\Feature\DemoFeaturePageProjector;
use Semitexa\Demo\Application\Service\Feature\FeatureSpec;
use Semitexa\Demo\Application\Payload\Request\Llm\LlmOverviewPayload;
use Semitexa\Demo\Application\Resource\Response\DemoFeatureResource;

#[AsPayloadHandler(payload: LlmOverviewPayload::class, resource: DemoFeatureResource::class)]
final class LlmOverviewHandler implements TypedHandlerInterface
{
    #[InjectAsReadonly]
    protected DemoFeaturePageProjector $projector;

    public function handle(LlmOverviewPayload $payload, DemoFeatureResource $resource): DemoFeatureResource
    {
        $spec = new FeatureSpec(
            section: 'llm',
            slug: 'overview',
            entryLine: 'The LLM module is not "chat pasted onto a framework". It gives your project a governed way to expose its own commands as AI-usable skills.',
            learnMoreLabel: 'See the module surface →',
            deepDiveLabel: 'Which moving parts matter first →',
            relatedSlugs: [],
            fallbackTitle: 'LLM Module Overview',
            fallbackSummary: 'What `semitexa/llm` adds to the framework and how your project can expose its own CLI skills to the assistant.',
            fallbackHighlights: ['#[AsTool]', 'custom tools', 'SkillManifest', 'policy-aware execution'],
            pageTitleSuffix: ' | Semitexa Demo',
            sectionLabel: 'LLM Module',
        );

        return $this->projector->project($resource, $spec)
            ->withResultPreviewTemplate('@project-layouts-semitexa-demo/components/previews/cli-command-workbench.html.twig', [
                'eyebrow' => 'Project Extension',
                'title' => 'Turn your own commands into skills',
                'summary' => 'The point of `semitexa/llm` is not only to ship one assistant command. The point is to let each project expose its own safe command surface to the assistant through explicit skill metadata.',
                'pillars' => [
                    ['title' => 'Your commands stay primary.', 'summary' => 'A skill starts as an ordinary Semitexa console command owned by your project or package.'],
                    ['title' => 'Metadata makes it usable.', 'summary' => '`#[AsTool]` adds summary, use/avoid guidance, MCP hints, confirmation mode, and argument policy.'],
                    ['title' => 'The manifest stays reviewable.', 'summary' => 'Only the commands you expose become part of the skill manifest the assistant may use.'],
                ],
                'commands' => [
                    ['name' => '#[AsCommand(...)]', 'purpose' => 'Define the real console command first.', 'value' => 'The assistant extends your CLI; it does not replace it with a second hidden automation layer.'],
                    ['name' => '#[AsTool(...)]', 'purpose' => 'Attach agent metadata to the command you want to expose.', 'value' => 'This is where you define the hints (read-only, destructive, idempotent), confirmation, exposed arguments, and usage guidance.'],
                    ['name' => 'bin/semitexa ai:tools --json', 'purpose' => 'See every tool the project declares.', 'value' => 'The inventory: surfaces, MCP hints and confirmation for each tool.'],
                    ['name' => 'bin/semitexa ai:skills --json', 'purpose' => 'Verify what the assistant can actually plan with.', 'value' => 'The assistant\'s manifest: a tool missing here (an object-valued input, the wrong surface) is one the assistant never proposes.'],
                ],
                'snippets' => [
                    ['label' => 'Minimal custom tool', 'code' => "#[AsCommand(name: 'reports:rebuild')]\n#[AsTool(summary: 'Rebuild reporting snapshots', idempotent: true)]\nfinal class RebuildReportsCommand extends Command {}"],
                    ['label' => 'Review what the assistant sees', 'code' => "bin/semitexa ai:tools --json   # every tool\nbin/semitexa ai:skills --json  # the assistant's manifest"],
                ],
            ])
            ->withL2ContentTemplate('@project-layouts-semitexa-demo/components/previews/checklist-panel.html.twig', [
                'eyebrow' => 'Own Skills',
                'title' => 'Good first examples for your project',
                'summary' => 'The best first skills are concrete operational or introspection commands that already have a clear CLI contract.',
                'rules' => [
                    'Start with safe read-only or low-blast-radius commands such as diagnostics, cache hygiene, index refresh, or report rebuilds.',
                    'Give each skill a strong `useWhen` and `avoidWhen` so neighboring commands do not blur together in planning.',
                    'Expose only the options an assistant should really control; do not default to "all arguments".',
                    'After the first skill works, grow the surface intentionally instead of dumping the whole CLI into the manifest.',
                ],
            ]);
    }
}
