<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class ConstantArgumentTestService
{
    public const DEFAULT_LEVEL = 400;

    /**
     * @param object $hub
     * @param int $level
     */
    public function __construct(private object $hub, private int $level)
    {
    }
}
