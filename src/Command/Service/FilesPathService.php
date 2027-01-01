<?php

declare(strict_types=1);

namespace YamlStandards\Command\Service;

class FilesPathService
{
    // empty `{}` and escaped `\{foo\}` are not matched
    private const REGEX_INNERMOST_BRACES = '/^(.*)\{([^{}]*[^{}\\\\])\}(.*)$/';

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
                foreach (self::expandPatternByBraces($pattern) as $expandedPattern) {
                    $pathToFiles[] = self::globRecursive($expandedPattern);
                }
            }
        }

        $pathToFiles = array_merge(...$pathToFiles);
        $pathToFiles = str_replace('\\', '/', $pathToFiles);

        return array_unique($pathToFiles);
    }

    /**
     * Searches also in all subdirectories, e.g. `config/*.yaml` finds `config/foo.yaml` and `config/packages/bar.yaml`
     *
     * @param string $pattern
     * @return string[]
     * @see https://www.php.net/manual/en/function.glob.php#106595
     */
    private static function globRecursive(string $pattern): array
    {
        $pathNames = self::globPaths($pattern);
        $files = array_filter($pathNames, 'is_file');

        foreach (self::globPaths(dirname($pattern) . '/*', GLOB_ONLYDIR | GLOB_NOSORT) as $dir) {
            $files = array_merge($files, self::globRecursive($dir . '/' . basename($pattern)));
        }

        return $files;
    }

    /**
     * Creates separate pattern for every alternative in braces, e.g. `{foo,bar}/*.yaml` => `foo/*.yaml`, `bar/*.yaml`
     * It replaces GLOB_BRACE flag of glob(), which is not available on every system (e.g. Alpine Linux)
     *
     * @param string $pattern
     * @return string[]
     */
    private static function expandPatternByBraces(string $pattern): array
    {
        if (preg_match(self::REGEX_INNERMOST_BRACES, $pattern, $matches) !== 1) {
            return [$pattern];
        }

        [, $before, $alternatives, $after] = $matches;
        $patterns = [[]];

        foreach (explode(',', $alternatives) as $alternative) {
            $patterns[] = self::expandPatternByBraces($before . $alternative . $after);
        }

        return array_values(array_unique(array_merge(...$patterns))); // nested braces generate same pattern more times
    }

    /**
     * @param string $pattern
     * @param int $flags
     * @return string[]
     */
    private static function globPaths(string $pattern, int $flags = 0): array
    {
        $paths = glob($pattern, $flags);

        return $paths === false ? [] : $paths;
    }
}
