<?php declare(strict_types=1);

namespace Tests\Fixtures;

use Sourcerer\Contract\Http\ControllerAbstract;
use Sourcerer\Contract\Http\HttpMethod;
use STDW\Contract\Http\ResponseInterface;


final class DuplicateAllowedController extends ControllerAbstract
{
    /** @var list<\Sourcerer\Contract\Http\HttpMethodInterface> */
    protected array $allowed = [
        HttpMethod::Get,
        HttpMethod::Get,
    ];


    public function get(): ResponseInterface
    {
        return $this->response;
    }
}
