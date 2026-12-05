<?php declare(strict_types=1);

namespace Tests\Fixtures;

use Sourcerer\Contract\Http\HttpMethodInterface;


enum AppHttpMethod: string implements HttpMethodInterface
{
    case Purge = 'purge';


    public function method(): string
    {
        return $this->value;
    }
}
