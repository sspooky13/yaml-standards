<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class AnotherTestService
{
    /**
     * @param object $service1
     * @param object $service2
     * @param object $service3
     */
    public function __construct(private object $service1, private object $service2, private object $service3)
    {
    }
}
