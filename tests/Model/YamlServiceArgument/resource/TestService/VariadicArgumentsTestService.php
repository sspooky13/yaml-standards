<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class VariadicArgumentsTestService
{
    /**
     * @var string
     */
    private $name;

    /**
     * @var object[]
     */
    private $handlers;

    /**
     * @param string $name
     * @param object ...$handlers
     */
    public function __construct(string $name, object ...$handlers)
    {
        $this->name = $name;
        $this->handlers = $handlers;
    }
}
