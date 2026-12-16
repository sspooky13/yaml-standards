<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class NestedListArgumentTestService
{
    /**
     * @param iterable<mixed> $allClients
     * @param iterable<mixed> $persistentClients
     */
    public function __construct(private iterable $allClients, private iterable $persistentClients = [])
    {
    }
}
