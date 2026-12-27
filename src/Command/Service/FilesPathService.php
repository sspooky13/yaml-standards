<?php

declare(strict_types=1);

namespace YamlStandards\Command\Service;

class FilesPathService
{
    /**
     * @param string[] $patterns
     * @return string[]
     */
    public static function getPathToFiles(array $patterns): array
    {
        $pathToFiles = [[]];

        foreach ($patterns as $pattern) {
            if (is_file($pattern)) {
                $pathToFiles[] = [$pattern];
            } else {
                $pathToFiles[] = self::globRecursive($pattern);
            }
        }

        $pathToFiles = array_merge(...$pathToFiles);
        $pathToFiles = str_replace('\\', '/', $pathToFiles);

        return array_unique($pathToFiles);
    }

    /**
     * @param string $pattern
     * @return string[]
     * @see https://www.php.net/manual/en/function.glob.php#106595
     */
    private static function globRecursive(string $pattern): array
    {
        $pathNames = self::globPaths($pattern, defined('GLOB_BRACE') ? GLOB_BRACE : 0);
        $files = array_filter($pathNames, 'is_file');

        foreach (self::globPaths(dirname($pattern) . '/*', GLOB_ONLYDIR | GLOB_NOSORT) as $dir) {
            $files = array_merge($files, self::globRecursive($dir . '/' . basename($pattern)));
        }

        return $files;
    }

    /**
     * @param string $pattern
     * @param int $flags
     * @return string[]
     */
    private static function globPaths(string $pattern, int $flags): array
    {
        $paths = glob($pattern, $flags);

        return $paths === false ? [] : $paths;
    }
}
