<?php

declare(strict_types=1);

use PHP_CodeSniffer\Standards\Generic\Sniffs\Metrics\CyclomaticComplexitySniff;
use PhpCsFixer\Fixer\Strict\DeclareStrictTypesFixer;
use PhpCsFixer\Fixer\Whitespace\SingleBlankLineAtEofFixer;
use Shopsys\CodingStandards\SetList\SetList as ShopsysSetList;
use SlevomatCodingStandard\Sniffs\Functions\FunctionLengthSniff;
use SlevomatCodingStandard\Sniffs\TypeHints\PropertyTypeHintSniff;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withSets([
        ShopsysSetList::SHOPSYS_CODING_STANDARD,
    ])
    ->withRules([
        DeclareStrictTypesFixer::class,
    ])
    ->withSpacing(lineEnding: "\n")
    ->withSkip([
        FunctionLengthSniff::class => [
            __DIR__ . '/src/Model/YamlIndent/YamlIndentDataFactory.php',
            __DIR__ . '/src/Model/Component/Parser/YamlParser.php',
            __DIR__ . '/src/Model/Config/YamlStandardConfigDefinition.php',
            __DIR__ . '/src/Command/YamlCommand.php',
            __DIR__ . '/tests/Model/YamlAlphabetical/YamlSortServiceTest.php',
            __DIR__ . '/src/Model/YamlServiceArgument/YamlServiceArgumentDataFactory.php',
        ],
        SingleBlankLineAtEofFixer::class => [
            __DIR__ . '/tests/Model/YamlEmptyLineAtEnd/resource/unfixed/foo.php', // this is only for unit test so this has to be skipped
        ],
        CyclomaticComplexitySniff::class . '.MaxExceeded' => [
            __DIR__ . '/src/Model/YamlIndent/YamlIndentDataFactory.php',
            __DIR__ . '/src/Model/YamlServiceArgument/YamlServiceArgumentDataFactory.php',
        ],
        // property $defaultName overrides untyped property of Symfony Command class in Symfony 5.4 and 6.4
        PropertyTypeHintSniff::class . '.MissingNativeTypeHint' => [
            __DIR__ . '/src/Command/YamlCommand.php',
        ],
    ]);
