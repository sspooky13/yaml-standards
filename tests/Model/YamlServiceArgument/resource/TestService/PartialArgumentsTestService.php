<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument\resource\TestService;

class PartialArgumentsTestService
{
    /**
     * @param object $autowiredService
     * @param object $anotherAutowiredService
     * @param object $manuallyWiredService
     * @param object $anotherManuallyWiredService
     */
    public function __construct(
        private object $autowiredService,
        private object $anotherAutowiredService,
        private object $manuallyWiredService,
        private object $anotherManuallyWiredService,
    ) {
    }
}
