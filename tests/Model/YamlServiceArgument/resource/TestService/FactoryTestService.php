<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class FactoryTestService
{
    /**
     * @var string
     */
    private $config;

    /**
     * @param string $config
     */
    public function __construct(string $config)
    {
        $this->config = $config;
    }
}
