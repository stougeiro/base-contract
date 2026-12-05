<?php declare(strict_types=1);

namespace Sourcerer\Contract\Http;


/**
 * A controller verb. method() returns the HTTP token; comparisons are
 * case-insensitive and the Allow header is emitted uppercase.
 */
interface HttpMethodInterface
{
    public function method(): string;
}
