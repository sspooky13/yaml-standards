<?php

declare(strict_types=1);

namespace YamlStandards\Model\Config;

class YamlStandardConfigSingleData
{
    /**
     * @param string[] $pathToFiles
     * @param string[] $pathToExcludedFiles
     * @param \YamlStandards\Model\Config\YamlStandardConfigSingleStandardData[] $yamlStandardConfigsSingleStandardData
     * @param string[] $pathsWithoutFiles
     */
    public function __construct(
        private array $pathToFiles,
        private array $pathToExcludedFiles,
        private array $yamlStandardConfigsSingleStandardData,
        private array $pathsWithoutFiles,
    ) {
    }

    /**
     * @return string[]
     */
    public function getPathToFiles(): array
    {
        return $this->pathToFiles;
    }

    /**
     * @return string[]
     */
    public function getPathToExcludedFiles(): array
    {
        return $this->pathToExcludedFiles;
    }

    /**
     * @return \YamlStandards\Model\Config\YamlStandardConfigSingleStandardData[]
     */
    public function getYamlStandardConfigsSingleStandardData(): array
    {
        return $this->yamlStandardConfigsSingleStandardData;
    }

    /**
     * @return string[]
     */
    public function getPathsWithoutFiles(): array
    {
        return $this->pathsWithoutFiles;
    }
}
