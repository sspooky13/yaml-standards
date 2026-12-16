<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class VariadicArgumentsTestService
{
    /**
     * @var object[]
     */
    private array $handlers;

    /**
     * @param string $name
     * @param object ...$handlers
     */
    public function __construct(private string $name, object ...$handlers)
    {
        $this->handlers = $handlers;
    }
}
