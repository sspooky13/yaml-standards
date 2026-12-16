<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class BlockMapTestService
{
    /**
     * @param array $filesystems
     */
    public function __construct(private array $filesystems)
    {
    }
}
