<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class SimpleTestService
{
    /**
     * @param string $param1
     * @param string $param2
     * @param int $param3
     */
    public function __construct(private string $param1, private string $param2, private int $param3)
    {
    }
}
