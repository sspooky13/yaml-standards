<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class LeadingArgumentsTestService
{
    /**
     * @param string $rootDir
     * @param string $cacheDir
     * @param object $autowiredService
     */
    public function __construct(private string $rootDir, private string $cacheDir, private object $autowiredService)
    {
    }
}
