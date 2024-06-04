<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class NestedListArgumentTestService
{
    /**
     * @var iterable
     */
    private $allClients;

    /**
     * @var iterable
     */
    private $persistentClients;

    /**
     * @param iterable $allClients
     * @param iterable $persistentClients
     */
    public function __construct(iterable $allClients, iterable $persistentClients = [])
    {
        $this->allClients = $allClients;
        $this->persistentClients = $persistentClients;
    }
}
