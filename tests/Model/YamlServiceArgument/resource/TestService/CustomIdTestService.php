<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class CustomIdTestService
{
    /**
     * @param object $dependency
     * @param string $parameter
     */
    public function __construct(private object $dependency, private string $parameter)
    {
    }
}
