<?php

declare(strict_types=1);

namespace Semitexa\Demo\Application\Handler\PayloadHandler\Llm;

use Semitexa\Core\Attribute\AsPayloadHandler;
use Semitexa\Core\Attribute\InjectAsReadonly;
use Semitexa\Core\Contract\TypedHandlerInterface;
use Semitexa\Demo\Application\Service\Feature\DemoFeaturePageProjector;
use Semitexa\Demo\Application\Service\Feature\FeatureSpec;
use Semitexa\Demo\Application\Payload\Request\Llm\LlmExecutionFlowPayload;
use Semitexa\Demo\Application\Resource\Response\DemoFeatureResource;
use Semitexa\Demo\Application\Service\DemoSourceCodeReader;
use Semitexa\Assistant\Application\Service\SkillExecutor;
use Semitexa\Assistant\Application\Service\Planner;
use Semitexa\Assistant\Application\Service\ConversationSession;

#[AsPayloadHandler(payload: LlmExecutionFlowPayload::class, resource: DemoFeatureResource::class)]
final class LlmExecutionFlowHandler implements TypedHandlerInterface
{
    #[InjectAsReadonly]
    protected DemoFeaturePageProjector $projector;

    #[InjectAsReadonly]
    protected DemoSourceCodeReader $sourceCodeReader;

    public function handle(LlmExecutionFlowPayload $payload, DemoFeatureResource $resource): DemoFeatureResource
    {
        $spec = new FeatureSpec(
            section: 'llm',
            slug: 'execution-flow',
            entryLine: 'The important part is not that the model can talk. The important part is that the path from intent to execution is structured, inspectable, and policy-gated.',
            learnMoreLabel: 'See the planning flow →',
            deepDiveLabel: 'Where the safety boundaries sit →',
            relatedSlugs: [],
            fallbackTitle: 'Execution Flow',
            fallbackSummary: 'How a user request becomes a planner decision, a reviewed skill proposal, and finally a real console execution.',
            fallbackHighlights: ['Planner', 'PlannerResponse', 'SkillExecutor', 'ConversationSession'],
            pageTitleSuffix: ' | Semitexa Demo',
            sectionLabel: 'LLM Module',
        );

        // v1 page title uses a hand-authored short form ("LLM Execution Flow"), not the document
        // title ("Execution Flow"). Override the projector-computed title to preserve parity.
        return $this->projector->project($resource, $spec)
            ->pageTitle('LLM Execution Flow | Semitexa Demo')
            ->withSourceCode([
                'Assistant Loop Example' => $this->sourceCodeReader->readProjectRelativeSource('packages/semitexa-demo/resources/examples/Llm/AssistantLoop.example.php'),
                'Planner' => $this->sourceCodeReader->readClassSource(Planner::class),
                'Skill Executor' => $this->sourceCodeReader->readClassSource(SkillExecutor::class),
                'Conversation Session' => $this->sourceCodeReader->readClassSource(ConversationSession::class),
            ])
            ->withResultPreviewTemplate('@project-layouts-semitexa-demo/components/previews/data-table.html.twig', [
                'eyebrow' => 'Execution Stages',
                'title' => 'From prompt to command run',
                'summary' => 'The model does not get arbitrary shell access. It receives a bounded skill catalog and must answer in one of a few typed planner formats.',
                'codeSnippet' => <<<'PHP'
// Scoped to the surface: what the planner is shown is what it may propose.
$manifest = $registry->buildManifest()->forChannels(['web']);
$systemPrompt = $planner->buildSystemPrompt($manifest);
$request = new LlmRequest(
    systemPrompt: $systemPrompt,
    userMessage: $input,
    history: $session->getHistory(),
);
$llmResponse = $provider->complete($request);
$decision = $planner->parseResponse($llmResponse);
if ($decision->type->value === 'propose_skill' && $decision->skill !== null) {
    $result = $executor->execute($decision->skill, $decision->arguments, $manifest, 'web');
}
PHP,
                'columns' => ['Stage', 'Primary class', 'What happens'],
                'rows' => [
                    [['text' => 'Build skill surface'], ['text' => 'SkillRegistry + ScopedSkillManifest', 'code' => true], ['text' => 'Collect the skills this surface may run and compress them into the planner prompt.']],
                    [['text' => 'Ask the provider'], ['text' => 'LlmProviderInterface + LlmRequest', 'code' => true], ['text' => 'Send system prompt, user message, and recent conversation history to the backend.']],
                    [['text' => 'Parse the decision'], ['text' => 'Planner + PlannerResponse', 'code' => true], ['text' => 'Accept only answer, ask, propose_skill, or refuse in structured JSON form.']],
                    [['text' => 'Gate execution'], ['text' => 'confirmation + SkillExecutor', 'code' => true], ['text' => 'Check confirmation needs, validate arguments, and reject anything outside the manifest.']],
                    [['text' => 'Maintain context'], ['text' => 'ConversationSession', 'code' => true], ['text' => 'Keep a trimmed in-memory history so the assistant can continue the same operator conversation.']],
                ],
            ])
            ->withL2ContentTemplate('@project-layouts-semitexa-demo/components/previews/checklist-panel.html.twig', [
                'eyebrow' => 'Safety Edges',
                'title' => 'Where the module deliberately says no',
                'summary' => 'The package has several places where it rejects or degrades behavior instead of pretending everything is fine.',
                'rules' => [
                    'If the provider is unhealthy, `ai` stops before opening a misleading assistant loop.',
                    'If the model returns invalid JSON, the planner falls back to a safe typed response instead of blindly executing text.',
                    'If a proposed skill is absent from the manifest or uses disallowed arguments, `SkillExecutor` throws a policy violation.',
                    'If confirmation is required, the operator still gets the final say unless `--yes` was explicitly chosen.',
                ],
            ]);
    }
}
