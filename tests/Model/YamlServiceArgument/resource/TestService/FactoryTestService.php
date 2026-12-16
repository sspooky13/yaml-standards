<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class FactoryTestService
{
    /**
     * @param string $config
     */
    public function __construct(private string $config)
    {
    }
}
