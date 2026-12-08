<?php

declare(strict_types=1);

namespace Semitexa\Demo\Application\Resource\Response;

use Semitexa\Core\Attribute\AsResource;
use Semitexa\Core\Contract\ResourceInterface;
use Semitexa\Ssr\Application\Service\Http\Response\HtmlResponse;

#[AsResource(handle: 'demo_shadow_landing', template: '@project-layouts-semitexa-demo/shadow/landing.html.twig')]
class ShadowLandingResource extends HtmlResponse implements ResourceInterface
{
}
