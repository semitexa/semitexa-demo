<?php

declare(strict_types=1);

namespace Semitexa\Demo\Application\Handler\PayloadHandler\Shadow;

use Semitexa\Core\Attribute\AsPayloadHandler;
use Semitexa\Core\Contract\TypedHandlerInterface;
use Semitexa\Demo\Application\Payload\Request\Shadow\ShadowLandingPayload;
use Semitexa\Demo\Application\Resource\Response\ShadowLandingResource;

#[AsPayloadHandler(payload: ShadowLandingPayload::class, resource: ShadowLandingResource::class)]
final class ShadowLandingHandler implements TypedHandlerInterface
{
    public function handle(ShadowLandingPayload $payload, ShadowLandingResource $resource): ShadowLandingResource
    {
        return $resource->pageTitle('Linden Street Bakery');
    }
}
