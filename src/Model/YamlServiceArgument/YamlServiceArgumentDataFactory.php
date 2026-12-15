<?php

declare(strict_types=1);

namespace YamlStandards\Model\YamlServiceArgument;

use ReflectionClass;
use ReflectionParameter;
use YamlStandards\Model\Component\YamlService;
use YamlStandards\Model\Config\StandardParametersData;
use YamlStandards\Model\Config\YamlStandardConfigDefinition;
use YamlStandards\Model\YamlServiceAliasing\YamlServiceAliasingDataFactory;

class YamlServiceArgumentDataFactory
{
    private const ARGUMENTS_KEY = 'arguments';

    private const ARGUMENT_DEFINITION_GRADUALLY = YamlStandardConfigDefinition::CONFIG_PARAMETERS_SERVICE_ARGUMENT_TYPE_VALUE_GRADUALLY;
    private const ARGUMENT_DEFINITION_SPECIFICALLY = YamlStandardConfigDefinition::CONFIG_PARAMETERS_SERVICE_ARGUMENT_TYPE_VALUE_SPECIFICALLY;

    /**
     * @param string[] $yamlLines
     * @return string[]
     */
    public static function getCorrectYamlLines(array $yamlLines, StandardParametersData $standardParametersData): array
    {
        foreach ($yamlLines as $key => $yamlLine) {
            if (YamlServiceAliasingDataFactory::belongLineToServices($yamlLines, $key) === false) {
                continue;
            }

            $explodedLine = explode(':', $yamlLine);
            [$lineKey] = $explodedLine;
            $trimmedLineKey = trim($lineKey);
            $countOfRowIndents = YamlService::rowIndentsOf($yamlLine);

            $argumentsShouldBeDefined = $standardParametersData->getServiceArgumentType();
            if ($trimmedLineKey === self::ARGUMENTS_KEY && self::isInsideCallsSection($yamlLines, $key, $countOfRowIndents) === false) {
                $classNameWhereArgumentsBelong = YamlService::getServiceClassName($yamlLines, $key, $countOfRowIndents);

                // only plain application services (service id === class) are reformatted; a service with a
                // custom id or a `class:` override (typically a framework service) may have its arguments
                // manipulated elsewhere by index or name (a compiler pass), which we cannot see here, so
                // reformatting its argument style could break that wiring - leave such a service untouched
                if (YamlService::getServiceId($yamlLines, $key, $countOfRowIndents) !== $classNameWhereArgumentsBelong) {
                    continue;
                }

                // factory services build the object through a factory callable, so the arguments map to
                // the factory method's parameters, not the class constructor; that callable cannot be
                // reliably resolved here (it may reference a service by id), so leave the service untouched
                if (YamlService::hasSiblingKey($yamlLines, $key, $countOfRowIndents, 'factory')) {
                    continue;
                }

                // an argument whose value is a block-style multi-line structure (nested mapping/sequence)
                // has no safe single-line reformatting - converting the entry would drop its key or emit
                // a dangling empty dash and would not round-trip back - so leave the whole service untouched
                if (YamlService::hasBlockEntryWithNestedValue($yamlLines, $key, $countOfRowIndents)) {
                    continue;
                }

                $class = new ReflectionClass($classNameWhereArgumentsBelong);
                if ($class->isInterface()) {
                    continue;
                }
                $constructor = $class->getConstructor();
                if ($constructor === null) {
                    continue;
                }
                // a variadic parameter takes all remaining positional values, which have no name of their own,
                // so it is left out - an argument that would map onto it makes the service untouched
                $parameters = array_values(array_filter($constructor->getParameters(), static function (ReflectionParameter $parameter): bool {
                    return $parameter->isVariadic() === false;
                }));

                // named arguments may be written in any order, positional ones may not - before converting to
                // dashes put them in the constructor order, or leave the service untouched when that is not safe
                if ($argumentsShouldBeDefined === self::ARGUMENT_DEFINITION_GRADUALLY) {
                    $yamlLinesInConstructorOrder = self::getYamlLinesWithNamedArgumentsInConstructorOrder($yamlLines, $key, $parameters);
                    if ($yamlLinesInConstructorOrder === null) {
                        continue;
                    }
                    $yamlLines = $yamlLinesInConstructorOrder;
                }

                $parameterPosition = 0;
                $flowCollectionDepth = 0;
                $argumentItemIndents = null;
                $yamlLinesBeforeService = $yamlLines;
                while ($key < count($yamlLines)) {
                    $key++;
                    if (!isset($yamlLines[$key])) {
                        break;
                    }
                    $nextYamlLine = $yamlLines[$key];
                    $trimmedNextLine = trim($nextYamlLine);
                    if ($trimmedNextLine === '') {
                        continue;
                    }
                    $countOfNextRowIndents = YamlService::rowIndentsOf($nextYamlLine);

                    // we are inside a multi-line flow collection ({ } / [ ]) - these lines are part of the
                    // value of a single argument, not arguments themselves, so leave them untouched
                    if ($flowCollectionDepth > 0) {
                        $flowCollectionDepth += YamlService::getFlowCollectionDepthChange($nextYamlLine);
                        continue;
                    }

                    // the arguments block ended - we reached a dedent or a sibling key (e.g. `class:`);
                    // a block sequence item may share the indent of the `arguments:` key, so it does not end the block
                    if (YamlService::isEndOfBlock($trimmedNextLine, $countOfNextRowIndents, $countOfRowIndents)) {
                        break;
                    }

                    // the first entry sets the indent shared by all direct argument entries
                    if ($argumentItemIndents === null) {
                        $argumentItemIndents = $countOfNextRowIndents;
                    }

                    // more deeply indented than an entry - this is a nested (block) value of the previous
                    // argument (e.g. a map or list), not an argument itself, so leave it untouched
                    if ($countOfNextRowIndents > $argumentItemIndents) {
                        $flowCollectionDepth += YamlService::getFlowCollectionDepthChange($nextYamlLine);
                        continue;
                    }

                    if ($argumentsShouldBeDefined === self::ARGUMENT_DEFINITION_SPECIFICALLY) {
                        if ($countOfNextRowIndents >= $countOfRowIndents && YamlService::isLineStartOfArrayWithKeyAndValue($trimmedNextLine)) {
                            // more positional arguments than named constructor parameters (variadic or invalid
                            // definition) - there is no name for this one, so revert the whole service
                            if (array_key_exists($parameterPosition, $parameters) === false) {
                                $yamlLines = $yamlLinesBeforeService;
                                break;
                            }
                            $explodedNextLine = explode('-', $nextYamlLine, 2);
                            [, $nextLineValue] = $explodedNextLine;
                            $trimmedNextLineValue = trim($nextLineValue);
                            $indents = YamlService::createCorrectIndentsByCountOfIndents($countOfNextRowIndents);
                            $yamlLines[$key] = sprintf('%s$%s: %s', $indents, $parameters[$parameterPosition]->getName(), $trimmedNextLineValue);
                            $parameterPosition++;
                        }
                    }
                    if ($argumentsShouldBeDefined === self::ARGUMENT_DEFINITION_GRADUALLY) {
                        // only touch entries actually written in the specifically form ($param: value); a line already starting with `-` is a dash item (e.g. an inline `- { ... }` value) and must be left untouched
                        if ($countOfNextRowIndents > $countOfRowIndents && strncmp($trimmedNextLine, '-', 1) !== 0 && YamlService::isLineOfParameterDeterminedSpecifically($trimmedNextLine) && trim(explode(':', $trimmedNextLine)[0]) !== self::ARGUMENTS_KEY) {
                            $explodedNextLine = explode(':', $nextYamlLine, 2);
                            if (count($explodedNextLine) >= 2) {
                                [, $nextLineValue] = $explodedNextLine;
                                $trimmedNextLineValue = trim($nextLineValue);
                                $indents = YamlService::createCorrectIndentsByCountOfIndents($countOfNextRowIndents);
                                $yamlLines[$key] = sprintf('%s- %s', $indents, $trimmedNextLineValue);
                            }
                        }
                    }

                    $flowCollectionDepth += YamlService::getFlowCollectionDepthChange($nextYamlLine);
                }
            }
        }

        return $yamlLines;
    }

    /**
     * @param string[] $yamlLines
     */
    private static function isInsideCallsSection(array $yamlLines, int $currentKey, int $currentIndents): bool
    {
        for ($i = $currentKey - 1; $i >= 0; $i--) {
            $line = $yamlLines[$i];
            if (trim($line) === '') {
                continue;
            }
            $lineIndents = YamlService::rowIndentsOf($line);
            if ($lineIndents < $currentIndents) {
                $trimmedLine = trim($line);
                if (strncmp($trimmedLine, '-', 1) === 0) {
                    $currentIndents = $lineIndents;
                    continue;
                }
                $lineKey = trim(explode(':', $trimmedLine)[0]);

                return $lineKey === 'calls';
            }
        }

        return false;
    }

    /**
     * Yaml lines with the named arguments ($param: value) of the block on $argumentsKey reordered to the constructor
     * order, so they can be turned into positional ones. Null when that cannot be done safely: an entry is positional
     * or not a constructor parameter, the named parameters are not exactly the leading ones (a gap has no positional
     * equivalent; the trailing ones are autowired), or a reorder is needed but an entry spans more lines or a comment
     * or blank line lies between the entries.
     *
     * @param string[] $yamlLines
     * @param int $argumentsKey
     * @param \ReflectionParameter[] $parameters
     * @return string[]|null
     */
    private static function getYamlLinesWithNamedArgumentsInConstructorOrder(array $yamlLines, int $argumentsKey, array $parameters): ?array
    {
        $parameterPositions = [];
        foreach ($parameters as $position => $parameter) {
            $parameterPositions['$' . $parameter->getName()] = $position;
        }

        $argumentsIndents = YamlService::rowIndentsOf($yamlLines[$argumentsKey]);
        $entryPositions = []; // key of the entry line => constructor position
        $entryIndents = null;
        $flowCollectionDepth = 0;
        $isAnyEntryMultiLine = false;
        $isGapAfterLastEntry = false;
        $isGapBetweenEntries = false;
        $key = $argumentsKey;

        while (array_key_exists($key + 1, $yamlLines)) {
            $key++;
            $line = $yamlLines[$key];
            $trimmedLine = trim($line);

            if ($flowCollectionDepth > 0) {
                $isAnyEntryMultiLine = true;
                $flowCollectionDepth += YamlService::getFlowCollectionDepthChange($line);
                continue;
            }
            if ($trimmedLine === '' || YamlService::isLineComment($line)) {
                $isGapAfterLastEntry = true;
                continue;
            }
            $lineIndents = YamlService::rowIndentsOf($line);
            if (YamlService::isEndOfBlock($trimmedLine, $lineIndents, $argumentsIndents)) {
                break;
            }
            if ($entryIndents === null) {
                $entryIndents = $lineIndents;
            }
            if ($lineIndents > $entryIndents) {
                $isAnyEntryMultiLine = true;
                $flowCollectionDepth += YamlService::getFlowCollectionDepthChange($line);
                continue;
            }

            $parameterName = trim(explode(':', $trimmedLine)[0]);
            if (YamlService::hasLineDashOnStartOfLine($trimmedLine) || array_key_exists($parameterName, $parameterPositions) === false) {
                return null;
            }
            if ($isGapAfterLastEntry && $entryPositions !== []) {
                $isGapBetweenEntries = true;
            }
            $isGapAfterLastEntry = false;
            $entryPositions[$key] = $parameterPositions[$parameterName];
            $flowCollectionDepth += YamlService::getFlowCollectionDepthChange($line);
        }

        $sortedPositions = array_values($entryPositions);
        sort($sortedPositions);
        if ($entryPositions === [] || $sortedPositions !== range(0, count($entryPositions) - 1)) {
            return null;
        }
        if (array_values($entryPositions) === $sortedPositions) {
            return $yamlLines;
        }
        if ($isAnyEntryMultiLine || $isGapBetweenEntries) {
            return null;
        }

        $entryLines = [];
        foreach ($entryPositions as $entryKey => $position) {
            $entryLines[$position] = $yamlLines[$entryKey];
        }
        ksort($entryLines);
        $reorderedYamlLines = $yamlLines;
        foreach (array_keys($entryPositions) as $index => $entryKey) {
            $reorderedYamlLines[$entryKey] = $entryLines[$index];
        }

        return $reorderedYamlLines;
    }
}
