<?php

declare(strict_types=1);

namespace Semitexa\Demo\Application\Payload\Request\Shadow;

use Semitexa\Core\Attribute\AsPublicPayload;
use Semitexa\Core\Attribute\ServedOnShadowHosts;
use Semitexa\Demo\Application\Resource\Response\ShadowLandingResource;

/**
 * A landing page as an app would serve it on a shadow host (SHADOW_HOSTS):
 * its own words, its own stylesheet, and nothing on it that says which
 * framework built it. `bin/semitexa shadow:probe --page=/demo/shadow/landing
 * <host>` names nothing on it; the demo's other pages talk about Semitexa.
 */
#[ServedOnShadowHosts]
#[AsPublicPayload(
    path: '/demo/shadow/landing',
    methods: ['GET'],
    responseWith: ShadowLandingResource::class,
    produces: ['text/html'],
)]
class ShadowLandingPayload
{
}
