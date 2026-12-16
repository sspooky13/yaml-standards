<?php

declare(strict_types=1);

namespace YamlStandards\Model\Component\Cache\Exception;

use Exception;

class CustomPathToCacheDirectoryNotFound extends Exception implements NativeCacheExceptionInterface
{
}
