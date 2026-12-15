<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class LeadingArgumentsTestService
{
    /**
     * @var string
     */
    private $rootDir;

    /**
     * @var string
     */
    private $cacheDir;

    /**
     * @var object
     */
    private $autowiredService;

    /**
     * @param string $rootDir
     * @param string $cacheDir
     * @param object $autowiredService
     */
    public function __construct(string $rootDir, string $cacheDir, object $autowiredService)
    {
        $this->rootDir = $rootDir;
        $this->cacheDir = $cacheDir;
        $this->autowiredService = $autowiredService;
    }
}
