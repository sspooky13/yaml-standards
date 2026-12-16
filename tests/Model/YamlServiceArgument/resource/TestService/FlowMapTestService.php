<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class FlowMapTestService
{
    private mixed $firstParameter;

    /**
     * @param mixed $firstParameter
     * @param object $container
     * @param mixed[] $validatorMap
     */
    public function __construct($firstParameter, private object $container, private array $validatorMap)
    {
        $this->firstParameter = $firstParameter;
    }
}
