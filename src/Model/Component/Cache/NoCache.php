<?php

declare(strict_types=1);

namespace YamlStandards\Model\Component\Cache;

use Override;

class NoCache implements CacheInterface
{
    /**
     * {@inheritdoc}
     */
    #[Override]
    public function getCachedPathToFiles(array $pathToFiles, int $configNumber, string $pathToCacheDir): array
    {
        return $pathToFiles;
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function cacheFiles(array $pathToFiles, int $configNumber, string $pathToCacheDir): void
    {
        // do nothing
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function deleteCacheFileIfConfigFileWasChanged(string $pathToConfigFile, string $pathToCacheDir): void
    {
        // do nothing
    }
}
