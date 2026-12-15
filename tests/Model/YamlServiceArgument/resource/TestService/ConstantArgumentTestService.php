<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class ConstantArgumentTestService
{
    public const DEFAULT_LEVEL = 400;

    /**
     * @var object
     */
    private $hub;

    /**
     * @var int
     */
    private $level;

    /**
     * @param object $hub
     * @param int $level
     */
    public function __construct(object $hub, int $level)
    {
        $this->hub = $hub;
        $this->level = $level;
    }
}
