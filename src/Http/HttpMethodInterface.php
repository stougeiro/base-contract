<?php declare(strict_types=1);

namespace Sourcerer\Contract\Http;


/**
 * A controller verb. The method token is normalized by ControllerAbstract.
 */
interface HttpMethodInterface
{
    public function method(): string;
}
