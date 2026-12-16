<?php

declare(strict_types=1);

namespace YamlStandards\Model\Config;

class YamlStandardConfigSingleData
{
    /**
     * @param string[] $pathToFiles
     * @param string[] $pathToExcludedFiles
     * @param \YamlStandards\Model\Config\YamlStandardConfigSingleStandardData[] $yamlStandardConfigsSingleStandardData
     */
    public function __construct(
        private array $pathToFiles,
        private array $pathToExcludedFiles,
        private array $yamlStandardConfigsSingleStandardData,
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
}
