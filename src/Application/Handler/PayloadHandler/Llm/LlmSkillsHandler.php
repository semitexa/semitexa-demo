<?php

declare(strict_types=1);

namespace Semitexa\Demo\Application\Handler\PayloadHandler\Llm;

use Semitexa\Core\Attribute\AsPayloadHandler;
use Semitexa\Core\Attribute\InjectAsReadonly;
use Semitexa\Core\Contract\TypedHandlerInterface;
use Semitexa\Demo\Application\Service\Feature\DemoFeaturePageProjector;
use Semitexa\Demo\Application\Service\Feature\FeatureSpec;
use Semitexa\Demo\Application\Payload\Request\Llm\LlmSkillsPayload;
use Semitexa\Demo\Application\Resource\Response\DemoFeatureResource;
use Semitexa\Demo\Application\Service\DemoSourceCodeReader;

#[AsPayloadHandler(payload: LlmSkillsPayload::class, resource: DemoFeatureResource::class)]
final class LlmSkillsHandler implements TypedHandlerInterface
{
    #[InjectAsReadonly]
    protected DemoFeaturePageProjector $projector;

    #[InjectAsReadonly]
    protected DemoSourceCodeReader $sourceCodeReader;

    public function handle(LlmSkillsPayload $payload, DemoFeatureResource $resource): DemoFeatureResource
    {
        $spec = new FeatureSpec(
            section: 'llm',
            slug: 'skills',
            entryLine: 'A Semitexa tool is not a prompt trick. It is a normal console command with explicit metadata attached to it, in the Model Context Protocol\'s own words.',
            learnMoreLabel: 'See the tool authoring path →',
            deepDiveLabel: 'What metadata the registry extracts →',
            relatedSlugs: [],
            fallbackTitle: 'Adding Tools',
            fallbackSummary: 'How a console command becomes a tool an agent may call through `#[AsTool]`, MCP hints, and registry discovery.',
            fallbackHighlights: ['#[AsTool]', '#[AsCommand]', 'readOnly / destructive / idempotent', 'env::AI_ENABLE_*'],
            pageTitleSuffix: ' | Semitexa Demo',
            sectionLabel: 'LLM Module',
        );

        return $this->projector->project($resource, $spec)
            ->withSourceCode([
                'Read-Only Tool Example' => $this->sourceCodeReader->readProjectRelativeSource('packages/semitexa-demo/resources/examples/Llm/ReadOnlySkill.example.php'),
                'Mutating Tool Example' => $this->sourceCodeReader->readProjectRelativeSource('packages/semitexa-demo/resources/examples/Llm/MutatingSkill.example.php'),
                'Env-Controlled Tool Example' => $this->sourceCodeReader->readProjectRelativeSource('packages/semitexa-demo/resources/examples/Llm/EnvControlledSkill.example.php'),
            ])
            ->withResultPreviewTemplate('@project-layouts-semitexa-demo/components/previews/data-table.html.twig', [
                'eyebrow' => 'Tool Modes',
                'title' => 'Three useful ways to author tools',
                'summary' => 'The important choice is not only the command name. It is the execution mode around it: read-only, mutating, or env-controlled.',
                'codeSnippet' => <<<'PHP'
#[AsCommand(name: 'seed:demo-data', description: 'Seed demo data')]
#[AsTool(
    allowed: 'env::AI_ENABLE_SEED_SKILL::false',
    summary: 'Seed local demo data only when explicitly enabled.',
    destructive: true,
    confirmation: ToolConfirmation::Always,
    exposeArguments: ['tenant', 'force'],
)]
final class SeedDemoDataCommand extends Command {}
PHP,
                'columns' => ['Mode', 'Typical metadata', 'Best for'],
                'rows' => [
                    [['text' => 'Read-only inspect tool'], ['text' => 'readOnly: true + confirmation never + expose `--json`', 'code' => true], ['text' => 'Safe introspection commands like DI inspection, diagnostics, listings, or status checks.']],
                    [['text' => 'Mutating maintenance tool'], ['text' => 'destructive / idempotent hints + confirmation always + narrow allowlist', 'code' => true], ['text' => 'Operations like cache clear, reindex, snapshot rebuild, or queue maintenance.']],
                    [['text' => 'Env-controlled tool'], ['text' => "allowed: 'env::AI_ENABLE_*::false'", 'code' => true], ['text' => 'Commands you want available only in selected environments or temporary rollout windows.']],
                    [['text' => 'Review pass'], ['text' => 'ai:tools --json, then ai:skills --json', 'code' => true], ['text' => 'The first lists every tool; the second is what the assistant can actually plan with. A tool in the first and not the second (an object-valued input, the wrong surface) is one the assistant never proposes.']],
                ],
            ])
            ->withL2ContentTemplate('@project-layouts-semitexa-demo/components/previews/checklist-panel.html.twig', [
                'eyebrow' => 'Authoring Rules',
                'title' => 'What makes a tool trustworthy',
                'summary' => 'The metadata is not decorative. It defines the execution contract an agent must stay inside.',
                'rules' => [
                    'Keep `summary`, `useWhen`, and `avoidWhen` concrete so the planner can distinguish neighboring commands.',
                    'Set `readOnly`, `destructive`, `idempotent` and `confirmation` honestly. The defaults are pessimistic: a tool that says nothing is taken to destroy things.',
                    'Expose only the options an agent should really touch: the argument policy is allowlisted by default.',
                    'Use `.env` gating for commands that should not be globally visible all the time.',
                    'After adding a tool, check it in `ai:tools --json` and in the assistant\'s manifest, `ai:skills --json`, before trusting the assistant to use it.',
                ],
            ]);
    }
}
