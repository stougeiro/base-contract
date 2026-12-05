<?php declare(strict_types=1);

namespace Tests\Fixtures;

use Sourcerer\Contract\Http\ControllerAbstract;
use STDW\Contract\Http\ResponseInterface;


final class InvalidTokenController extends ControllerAbstract
{
    /** @var list<\Sourcerer\Contract\Http\HttpMethodInterface> */
    protected array $allowed = [MalformedHttpMethod::Invalid];
}
