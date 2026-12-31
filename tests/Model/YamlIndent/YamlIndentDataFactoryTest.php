<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlIndent;

use PHPUnit\Framework\TestCase;
use YamlStandards\Model\Config\StandardParametersData;
use YamlStandards\Model\Config\YamlStandardConfigDefinition;

class YamlIndentDataFactoryTest extends TestCase
{
    public function testGetRightFileLinesByConfiguredCountOfIndents(): void
    {
        $yamlLines = ['foo:', '   bar:', '      - baz: qux', '        quux: quuz', '      - corge', 'grault: garply'];
        $correctYamlLinesByCountOfIndents = [
            2 => ['foo:', '  bar:', '    - baz: qux', '      quux: quuz', '    - corge', 'grault: garply'],
            4 => ['foo:', '    bar:', '        -   baz: qux', '            quux: quuz', '        - corge', 'grault: garply'],
        ];

        foreach ($correctYamlLinesByCountOfIndents as $countOfIndents => $correctYamlLines) {
            $standardParametersData = $this->getStandardsParametersData($countOfIndents, YamlStandardConfigDefinition::CONFIG_PARAMETERS_INDENTS_COMMENTS_WITHOUT_PARENT_VALUE_DEFAULT, false);

            $this->assertSame($correctYamlLines, $this->getRightYamlLines($yamlLines, $standardParametersData), sprintf('Wrong lines for %d indents', $countOfIndents));
        }
    }

    public function testArrayValueWithoutKeyHasOnlyOneSpaceAfterDash(): void
    {
        $yamlLines = ['foo:', '-   bar', '-   \'baz: qux\'', '-   { quux: quuz }', '-   !corge { grault: garply }'];
        $correctYamlLines = ['foo:', '    - bar', '    - \'baz: qux\'', '    - { quux: quuz }', '    - !corge { grault: garply }'];

        $standardParametersData = $this->getStandardsParametersData(4, YamlStandardConfigDefinition::CONFIG_PARAMETERS_INDENTS_COMMENTS_WITHOUT_PARENT_VALUE_DEFAULT, false);

        $this->assertSame($correctYamlLines, $this->getRightYamlLines($yamlLines, $standardParametersData));
    }

    public function testKeyAfterNestedValueStaysInSameArrayItem(): void
    {
        $yamlLines = ['- foo:', '    bar: baz', '  qux: quux', '- quuz: corge'];
        $correctYamlLines = ['-   foo:', '        bar: baz', '    qux: quux', '-   quuz: corge'];

        $standardParametersData = $this->getStandardsParametersData(4, YamlStandardConfigDefinition::CONFIG_PARAMETERS_INDENTS_COMMENTS_WITHOUT_PARENT_VALUE_DEFAULT, false);

        $this->assertSame($correctYamlLines, $this->getRightYamlLines($yamlLines, $standardParametersData));
    }

    public function testCommentHasIndentOfNextNonBlankLine(): void
    {
        $yamlLines = ['foo:', '# first comment', '', '# second comment', '  - bar: baz', '# third comment', '  - bar: qux'];
        $correctYamlLines = ['foo:', '    # first comment', '', '    # second comment', '    -   bar: baz', '    # third comment', '    -   bar: qux'];

        $standardParametersData = $this->getStandardsParametersData(4, YamlStandardConfigDefinition::CONFIG_PARAMETERS_INDENTS_COMMENTS_WITHOUT_PARENT_VALUE_DEFAULT, false);

        $this->assertSame($correctYamlLines, $this->getRightYamlLines($yamlLines, $standardParametersData));
    }

    public function testPreservedIndentIsUsedOnlyForCommentWithoutParent(): void
    {
        $yamlLines = ['foo:', ' # comment with parent', '  bar: baz', '  # comment without parent'];
        $correctYamlLines = ['foo:', '    # comment with parent', '    bar: baz', '  # comment without parent'];

        $standardParametersData = $this->getStandardsParametersData(4, YamlStandardConfigDefinition::CONFIG_PARAMETERS_INDENTS_COMMENTS_WITHOUT_PARENT_VALUE_PRESERVED, false);

        $this->assertSame($correctYamlLines, $this->getRightYamlLines($yamlLines, $standardParametersData));
    }

    public function testIgnoredCommentsIndentDoesNotAffectOtherLines(): void
    {
        $yamlLines = ['foo:', ' # first comment', '  bar: baz', '      # second comment', '  qux: quux'];
        $correctYamlLines = ['foo:', ' # first comment', '    bar: baz', '      # second comment', '    qux: quux'];

        $standardParametersData = $this->getStandardsParametersData(4, YamlStandardConfigDefinition::CONFIG_PARAMETERS_INDENTS_COMMENTS_WITHOUT_PARENT_VALUE_DEFAULT, true);

        $this->assertSame($correctYamlLines, $this->getRightYamlLines($yamlLines, $standardParametersData));
    }

    /**
     * @param string[] $yamlLines
     * @param \YamlStandards\Model\Config\StandardParametersData $standardParametersData
     * @return string[]
     */
    private function getRightYamlLines(array $yamlLines, StandardParametersData $standardParametersData): array
    {
        $yamlIndentDataFactory = new YamlIndentDataFactory();
        $rightYamlLines = [];

        foreach ($yamlLines as $key => $yamlLine) {
            $rightYamlLines[] = $yamlIndentDataFactory->getRightFileLines($yamlLines, $key, $standardParametersData, $yamlLine);
        }

        return $rightYamlLines;
    }

    /**
     * @param int $countOfIndents
     * @param string $indentsCommentsWithoutParent
     * @param bool $ignoreCommentsIndent
     * @return \YamlStandards\Model\Config\StandardParametersData
     */
    private function getStandardsParametersData(
        int $countOfIndents,
        string $indentsCommentsWithoutParent,
        bool $ignoreCommentsIndent,
    ): StandardParametersData {
        return new StandardParametersData(4, $countOfIndents, 4, YamlStandardConfigDefinition::CONFIG_PARAMETERS_SERVICE_ALIASING_TYPE_VALUE_SHORT, $indentsCommentsWithoutParent, [], $ignoreCommentsIndent, YamlStandardConfigDefinition::CONFIG_PARAMETERS_SERVICE_ARGUMENT_TYPE_VALUE_GRADUALLY);
    }
}
