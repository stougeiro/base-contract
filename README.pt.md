[English](README.md) | [Português](README.pt.md)

![PHP](https://img.shields.io/badge/PHP-%20^8.3-777BB4)
![PHPStan-Level](https://img.shields.io/badge/PHPStan-Level%209-224488)
![Pest-php](https://img.shields.io/badge/Tests-Passed-019733)
![License](https://img.shields.io/badge/License-MIT-777)

# Base Contract

Contratos e bases abstratas compartilhados por runtimes HTTP modulares e seus
módulos. Este pacote define apenas as fronteiras; ele não fornece kernel, router,
views ou implementação de transporte.

## ✨ Recursos

- `ModuleProviderInterface` e `ModuleProviderAbstract` para módulos de aplicação;
- `ControllerInterface` e `ControllerAbstract`, incluindo o comportamento padrão
  de `OPTIONS`/`Allow`;
- `HttpMethodInterface` e `HttpMethod` para verbos explícitos de controller;
- `RoutingMiddlewareCollectionInterface` para mapas de middleware de módulo e
  controller;
- `HttpException`, uma exceção que já carrega status HTTP e headers;
- `ErrorRendererInterface` para renderização de erros específica da aplicação;
- `ResultInterface`, `ActionServiceInterface` e `CheckServiceInterface`;
- `LogInterface`.

Kernels, routers, views e código específico de transporte pertencem a cada
runtime.

---

## 📦 Instalação

Instale via Composer:

```bash
composer require stougeiro/base-contract
```

### Requisitos

- PHP 8.3 ou superior.

---

## 🚀 Uso

Este pacote não tem runtime. Os exemplos abaixo são sugestões de implementação;
o runtime é responsável por instanciar providers e despachar controllers.

### Provider de módulo

```php
use Sourcerer\Contract\Module\ModuleProviderAbstract;

final class BlogModule extends ModuleProviderAbstract
{
    public function configure(): void
    {
        $this->routes(__DIR__ . '/routes.php');
        $this->middlewares(__DIR__ . '/middlewares.php');
    }
}
```

### Controller

```php
use Sourcerer\Contract\Http\ControllerAbstract;
use Sourcerer\Contract\Http\HttpMethod;
use Sourcerer\Contract\Http\HttpMethodInterface;
use STDW\Contract\Http\ResponseInterface;

final class HealthController extends ControllerAbstract
{
    /** @var list<HttpMethodInterface> */
    protected array $allowed = [HttpMethod::Get];

    public function get(): ResponseInterface
    {
        return $this->response->withBody('ok');
    }
}
```

`OPTIONS` é sempre respondido por `ControllerAbstract`, com `204 No Content` e o
header `Allow`. Um verbo fora de `$allowed` gera `405` por meio de
`HttpException`. Os handlers devem ser métodos públicos com o nome do token do
verbo.

### Verbos customizados

`HttpMethod` contém os verbos padrão. Aplicações e módulos podem adicionar seus
próprios verbos com um enum string-backed que implemente
`HttpMethodInterface`:

```php
use Sourcerer\Contract\Http\HttpMethodInterface;

enum AppHttpMethod: string implements HttpMethodInterface
{
    case Purge = 'purge';

    public function method(): string
    {
        return $this->value;
    }
}
```

```php
final class CacheController extends ControllerAbstract
{
    /** @var list<HttpMethodInterface> */
    protected array $allowed = [
        HttpMethod::Get,
        AppHttpMethod::Purge,
    ];

    public function purge(): ResponseInterface
    {
        return $this->response->withStatus(204);
    }
}
```

Controllers têm escopo de requisição: não compartilhe a mesma instância entre
requisições. `HttpException` atualmente aceita um valor por header.

---

## 🧠 Por quê?

Módulos precisam declarar rotas, controllers e middlewares sem depender de um
runtime concreto. Manter esses contratos em um pacote separado:

- mantém módulos dependentes apenas das fronteiras que realmente usam;
- permite que o mesmo módulo rode em runtimes HTTP diferentes (FPM, Swoole, ...);
- deixa transporte, kernel, views e bootstrap para cada runtime;
- evita dependências circulares entre módulos, runtimes e aplicações.

---

## 🤝 Contribuições

Contribuições são bem-vindas. Abra issues ou envie pull requests.

<br>

[<img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" width="170"/>](https://www.buymeacoffee.com/stougeiro)
