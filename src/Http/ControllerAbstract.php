<?php declare(strict_types=1);

namespace Sourcerer\Contract\Http;

use Sourcerer\Contract\Error\HttpException;

use STDW\Contract\Http\RequestInterface;
use STDW\Contract\Http\ResponseInterface;

use Closure;


/**
 * Base controller. The concrete controller is request-scoped: one instance per
 * request, never shared. The verbs are the lowercase names declared in
 * $allowed; 'options' is always answered by the framework. Nothing is
 * discovered, so helpers keep any name and visibility. The constructor is left
 * free for the concrete controller to use with ServiceFactoryInterface and
 * container::make().
 */
abstract class ControllerAbstract implements ControllerInterface
{
    /**
     * Verbs the concrete controller answers, without 'options'.
     *
     * @var list<HttpMethodInterface>
     */
    protected array $allowed = [];

    protected RequestInterface $request;

    protected ResponseInterface $response;


    /**
     * Answers OPTIONS with the Allow header.
     */
    final public function options(): ResponseInterface
    {
        return $this->optionsResponse();
    }

    /**
     * @param ResponseInterface $response The response accumulated by the middlewares.
     */
    final public function process(RequestInterface $request, ResponseInterface $response, Closure $next): ResponseInterface
    {
        $this->request = $request;
        $this->response = $response;

        $method = strtolower($this->request->getMethod());

        if ($method === 'options') {
            return $this->optionsResponse();
        }

        foreach ($this->allowed as $verb) {
            if (strtolower($verb->method()) === $method) {
                return $this->{$method}();
            }
        }

        return $this->notAllowed();
    }


    /**
     * Throws a 405 carrying the Allow header.
     */
    final protected function notAllowed(): never
    {
        throw new HttpException(405, 'Method Not Allowed', ['Allow' => $this->allowedHttpMethods()]);
    }


    private function optionsResponse(): ResponseInterface
    {
        return $this->response
            ->withStatus(204)
            ->withBody(null)
            ->withoutHeader('Content-Type')
            ->withoutHeader('Content-Length')
            ->withoutHeader('Transfer-Encoding')
            ->withoutHeader('Content-Encoding')
            ->withHeader('Allow', $this->allowedHttpMethods());
    }

    private function allowedHttpMethods(): string
    {
        $methods = array_map(
            static fn (HttpMethodInterface $verb): string => strtoupper($verb->method()),
            $this->allowed,
        );

        $methods[] = 'OPTIONS';

        return implode(', ', $methods);
    }
}
