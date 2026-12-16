<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class UnorderedMultiLineArgumentsTestService
{
    /**
     * @param string $name
     * @param string[] $mapping
     */
    public function __construct(private string $name, private array $mapping)
    {
    }
}
