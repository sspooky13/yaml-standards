<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument;

use Override;
use SebastianBergmann\Diff\Differ;
use SebastianBergmann\Diff\Output\UnifiedDiffOutputBuilder;
use YamlStandards\Model\AbstractChecker;
use YamlStandards\Model\Config\StandardParametersData;
use YamlStandards\Model\YamlServiceAliasing\YamlServiceAliasingDataFactory;
use YamlStandards\Result\Result;

/**
 * Check service file observe uniform aliasing
 */
class YamlServiceArgumentChecker extends AbstractChecker
{
    /**
     * @param string $pathToFile
     * @param \YamlStandards\Model\Config\StandardParametersData $standardParametersData
     * @return \YamlStandards\Result\Result
     */
    #[Override]
    public function check(string $pathToFile, StandardParametersData $standardParametersData): Result
    {
        $yamlContent = file_get_contents($pathToFile);
        $yamlContent = str_replace("\r", '', $yamlContent); // remove carriage returns
        $yamlLines = explode("\n", $yamlContent);

        if (YamlServiceAliasingDataFactory::existsServicesInHighestParent($yamlLines) === false) {
            return new Result($pathToFile, Result::RESULT_CODE_OK);
        }

        $correctYamlLines = YamlServiceArgumentDataFactory::getCorrectYamlLines($yamlLines, $standardParametersData);
        $correctYamlContent = implode("\n", $correctYamlLines);

        if ($yamlContent === $correctYamlContent) {
            return new Result($pathToFile, Result::RESULT_CODE_OK);
        }

        $differ = new Differ(new UnifiedDiffOutputBuilder());
        $diffBetweenStrings = $differ->diff($yamlContent, $correctYamlContent);

        return new Result($pathToFile, Result::RESULT_CODE_INVALID_FILE_SYNTAX, $diffBetweenStrings, true);
    }
}
