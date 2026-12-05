<?php declare(strict_types=1);

namespace Tests\Fixtures;

use Sourcerer\Contract\Http\HttpMethodInterface;


enum MalformedHttpMethod: string implements HttpMethodInterface
{
    case Options = 'options';
    case Invalid = 'bad token';


    public function method(): string
    {
        return $this->value;
    }
}
