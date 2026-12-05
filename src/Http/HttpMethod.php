<?php declare(strict_types=1);

namespace Sourcerer\Contract\Http;


/**
 * Standard HTTP methods answered by a controller. OPTIONS is handled by
 * ControllerAbstract and is intentionally absent.
 */
enum HttpMethod: string implements HttpMethodInterface
{
    case Get = 'get';
    case Head = 'head';
    case Post = 'post';
    case Put = 'put';
    case Patch = 'patch';
    case Delete = 'delete';


    public function method(): string
    {
        return $this->value;
    }
}
