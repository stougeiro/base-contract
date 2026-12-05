<?php declare(strict_types=1);

namespace Tests\Fixtures;

use Sourcerer\Contract\Http\ControllerAbstract;
use STDW\Contract\Http\ResponseInterface;


final class InvalidAllowedController extends ControllerAbstract
{
    /** @var array<int, mixed> */
    protected array $allowed = ['get'];


    public function get(): ResponseInterface
    {
        return $this->response;
    }
}
