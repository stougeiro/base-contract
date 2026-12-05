<?php declare(strict_types=1);

namespace Tests\Fixtures;

use Sourcerer\Contract\Http\ControllerAbstract;


final class OptionsAllowedController extends ControllerAbstract
{
    /** @var list<\Sourcerer\Contract\Http\HttpMethodInterface> */
    protected array $allowed = [MalformedHttpMethod::Options];
}
