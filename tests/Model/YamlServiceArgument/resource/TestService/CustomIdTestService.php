<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class CustomIdTestService
{
    /**
     * @var object
     */
    private $dependency;

    /**
     * @var string
     */
    private $parameter;

    /**
     * @param object $dependency
     * @param string $parameter
     */
    public function __construct(object $dependency, string $parameter)
    {
        $this->dependency = $dependency;
        $this->parameter = $parameter;
    }
}
