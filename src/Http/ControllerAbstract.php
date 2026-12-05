<?php declare(strict_types=1);

namespace Sourcerer\Contract\Http;

use Sourcerer\Contract\Error\HttpException;

use STDW\Contract\Http\RequestInterface;
use STDW\Contract\Http\ResponseInterface;

use Closure;
use LogicException;


/**
 * Base controller: the verbs are the lowercase names declared in the concrete
 * controller's $allowed list; 'options' is always answered by the framework.
 * Nothing is discovered, so helpers keep any name and visibility. The
 * constructor is left free for the concrete controller to use with
 * ServiceFactoryInterface and container::make().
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
        return $this->optionsResponse($this->normalizedHttpMethods());
    }

    /**
     * @param ResponseInterface $response The response accumulated by the middlewares.
     */
    final public function process(RequestInterface $request, ResponseInterface $response, Closure $next): ResponseInterface
    {
        $this->request = $request;
        $this->response = $response;

        $allowed = $this->normalizedHttpMethods();
        $method = strtolower($this->request->getMethod());

        if ($method === 'options') {
            return $this->optionsResponse($allowed);
        }

        foreach ($allowed as $verb) {
            if (strtolower($verb->method()) === $method) {
                return $this->{$method}();
            }
        }

        return $this->notAllowed($allowed);
    }


    /**
     * Throws a 405 carrying the Allow header.
     *
     * @param list<HttpMethodInterface> $allowed
     */
    final protected function notAllowed(array $allowed): never
    {
        throw new HttpException(405, 'Method Not Allowed', ['Allow' => $this->allowedHttpMethods($allowed)]);
    }


    /**
     * @param list<HttpMethodInterface> $allowed
     */
    private function optionsResponse(array $allowed): ResponseInterface
    {
        if ( ! isset($this->response)) {
            throw new LogicException(static::class .'::options() requires process() to initialize the response');
        }

        return $this->response
            ->withStatus(204)
            ->withBody(null)
            ->withoutHeader('Content-Type')
            ->withoutHeader('Content-Length')
            ->withoutHeader('Transfer-Encoding')
            ->withoutHeader('Content-Encoding')
            ->withHeader('Allow', $this->allowedHttpMethods($allowed));
    }

    /**
     * @return list<HttpMethodInterface>
     */
    private function normalizedHttpMethods(): array
    {
        /** @var array<int, mixed> $allowed */
        $allowed = $this->allowed;
        $normalized = [];
        $tokens = [];

        foreach ($allowed as $verb) {
            if ( ! $verb instanceof HttpMethodInterface) {
                throw new LogicException(static::class .'::$allowed must contain '. HttpMethodInterface::class .' values');
            }

            $token = strtolower($verb->method());

            if (preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $token) !== 1) {
                throw new LogicException(static::class ." declares invalid HTTP method '{$token}'");
            }

            if ($token === 'options') {
                throw new LogicException(static::class ." must not declare 'options'; it is handled automatically");
            }

            if (isset($tokens[$token])) {
                throw new LogicException(static::class ." declares duplicate HTTP method '{$token}'");
            }

            if ( ! method_exists($this, $token) || ! is_callable([$this, $token])) {
                throw new LogicException(static::class ." declares '{$token}' but has no callable {$token}() handler");
            }

            $tokens[$token] = true;
            $normalized[] = $verb;
        }

        return $normalized;
    }

    /**
     * @param list<HttpMethodInterface> $allowed
     */
    private function allowedHttpMethods(array $allowed): string
    {
        $methods = [];

        foreach ($allowed as $verb) {
            $methods[] = strtoupper(strtolower($verb->method()));
        }

        $methods[] = 'OPTIONS';

        return implode(', ', array_values(array_unique($methods)));
    }
}
