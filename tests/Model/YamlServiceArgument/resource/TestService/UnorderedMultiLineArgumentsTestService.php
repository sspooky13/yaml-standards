<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class UnorderedMultiLineArgumentsTestService
{
    /**
     * @var string
     */
    private $name;

    /**
     * @var string[]
     */
    private $mapping;

    /**
     * @param string $name
     * @param string[] $mapping
     */
    public function __construct(string $name, array $mapping)
    {
        $this->name = $name;
        $this->mapping = $mapping;
    }
}
