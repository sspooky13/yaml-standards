<?php

declare(strict_types=1);

namespace YamlStandards\Command;

use Override;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Yaml\Exception\ParseException;
use YamlStandards\Command\Service\ResultService;
use YamlStandards\Model\Component\Cache\NativeCache;
use YamlStandards\Model\Component\Cache\NoCache;
use YamlStandards\Model\Config\YamlStandardConfigLoader;
use YamlStandards\Result\Result;

class YamlCommand extends Command
{
    private const COMMAND_NAME = 'yaml-standards';

    public const ARGUMENT_PATH_TO_CONFIG_FILE = 'pathToConfigFile';
    public const OPTION_FIX = 'fix';
    public const OPTION_PATH_TO_CACHE_DIR = 'path-to-cache-dir';
    public const OPTION_DISABLE_CACHE = 'no-cache';
    public const OPTION_DISABLE_PROGRESS_BAR = 'no-progress-bar';

    // fixers run again while file is changing, because one fixer can change result of another, limit protects against fixers changing file back and forth
    private const MAX_COUNT_OF_FIX_ROUNDS = 10;

    /**
     * @var string
     */
    protected static $defaultName = self::COMMAND_NAME; // native type can't be defined, because parent property in Symfony 5.4 and 6.4 has no type

    #[Override]
    protected function configure(): void
    {
        $this
            ->setName(self::COMMAND_NAME) // set command name for symfony/console lower version as 3.4
            ->setDescription('Check yaml files respect standards')
            ->setHelp(<<<'HELP'
                The <info>%command.name%</info> command checks YAML files against standards defined in a config file and optionally fixes them.

                Check files using <comment>./yaml-standards.yaml</comment> in the current directory:
                  <info>%command.full_name%</info>

                Use a config file from a different location:
                  <info>%command.full_name% ./path/to/configFile.yaml</info>

                Fix problems automatically (only standards with a fixer):
                  <info>%command.full_name% --fix</info>

                In CI, disable the progress bar for a readable log:
                  <info>%command.full_name% --no-progress-bar</info>

                The config file defines which files to check, which to exclude and which standards to apply.
                Copy <comment>vendor/sspooky13/yaml-standards/example/yaml-standards.yaml</comment> as a starting point.

                Exit codes:
                  <info>0</info> All files respect standards (or were fixed).
                  <info>1</info> Some file does not respect standards.
                  <info>2</info> General error (file is not readable, invalid YAML syntax, no file found for path from <comment>pathsToCheck</comment>).

                Documentation and list of standards: <comment>https://github.com/sspooky13/yaml-standards</comment>
                HELP)
            ->addArgument(self::ARGUMENT_PATH_TO_CONFIG_FILE, InputArgument::OPTIONAL, 'Path to configuration file. By default configuration file is looking in root directory', './yaml-standards.yaml')
            ->addOption(self::OPTION_FIX, null, InputOption::VALUE_NONE, 'Automatically fix problems')
            ->addOption(self::OPTION_PATH_TO_CACHE_DIR, null, InputOption::VALUE_REQUIRED, 'Custom path to cache dir', sys_get_temp_dir() . '/')
            ->addOption(self::OPTION_DISABLE_CACHE, null, InputOption::VALUE_NONE, 'Disable cache functionality')
            ->addOption(self::OPTION_DISABLE_PROGRESS_BAR, null, InputOption::VALUE_NONE, 'Disable progress bar. Useful e.g. for nicer CI output.');
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $inputSettingData = new InputSettingData($input);
        $yamlStandardConfigLoader = new YamlStandardConfigLoader();
        $pathToConfigFile = $inputSettingData->getPathToConfigFile();
        $pathToCacheDir = $inputSettingData->getPathToCacheDir();
        $yamlStandardConfigTotalData = $yamlStandardConfigLoader->loadFromYaml($pathToConfigFile);
        $cache = $inputSettingData->isCacheDisabled() ? new NoCache() : new NativeCache();
        $cache->deleteCacheFileIfConfigFileWasChanged($pathToConfigFile, $pathToCacheDir);

        $symfonyStyle = new SymfonyStyle($input, $inputSettingData->isProgressBarDisabled() ? new NullOutput() : $output);
        $progressBar = $symfonyStyle->createProgressBar($yamlStandardConfigTotalData->getTotalCountOfFiles());
        $progressBar->setFormat('debug');
        $results = [[]];

        foreach ($yamlStandardConfigTotalData->getYamlStandardConfigsSingleData() as $configNumber => $yamlStandardConfigSingleData) {
            // config number 0 is reserved for config file
            ++$configNumber;

            foreach ($yamlStandardConfigSingleData->getPathsWithoutFiles() as $pathWithoutFiles) {
                $results[] = [new Result($pathWithoutFiles, Result::RESULT_CODE_GENERAL_ERROR, 'No file was found for this path.')];
            }

            $filesToCache = [];
            $cachedPathToFiles = $cache->getCachedPathToFiles($yamlStandardConfigSingleData->getPathToFiles(), $configNumber, $pathToCacheDir);

            foreach ($cachedPathToFiles as $pathToFile) {
                $fileResults = [];

                if ($this->isFileExcluded($pathToFile, $yamlStandardConfigSingleData->getPathToExcludedFiles())) {
                    $filesToCache[] = $pathToFile;
                    $progressBar->advance();

                    continue;
                }

                if (is_readable($pathToFile) === false) {
                    $message = 'File is not readable.';
                    $results[] = [new Result($pathToFile, Result::RESULT_CODE_GENERAL_ERROR, $message)];
                    $progressBar->advance();

                    continue;
                }

                try {
                    if ($inputSettingData->isFixEnabled()) {
                        $fileResults = $this->fixFile($pathToFile, $yamlStandardConfigSingleData->getYamlStandardConfigsSingleStandardData());
                    }

                    foreach ($yamlStandardConfigSingleData->getYamlStandardConfigsSingleStandardData() as $yamlStandardConfigSingleCheckerData) {
                        if ($yamlStandardConfigSingleCheckerData->getFixer() !== null && $inputSettingData->isFixEnabled()) {
                            continue;
                        }

                        $checker = $yamlStandardConfigSingleCheckerData->getChecker();
                        $fileResults[] = $checker->runCheck($pathToFile, $yamlStandardConfigSingleCheckerData->getStandardParametersData());
                    }
                } catch (ParseException $e) {
                    $message = sprintf('Unable to parse the YAML string: %s', $e->getMessage());
                    $fileResults[] = new Result($pathToFile, Result::RESULT_CODE_GENERAL_ERROR, $message);
                }

                if (ResultService::getResultCodeByResults($fileResults) === Result::RESULT_CODE_OK_AS_INTEGER) {
                    $filesToCache[] = $pathToFile;
                }
                $results[] = $fileResults;
                $progressBar->advance();
            }

            $cache->cacheFiles($filesToCache, $configNumber, $pathToCacheDir);
        }
        $progressBar->finish();
        /** @var \YamlStandards\Result\Result[] $mergedResult */
        $mergedResult = array_merge(...$results); // add all results to one array instead of multidimensional array with results for every file

        return $this->printOutput($output, $mergedResult);
    }

    /**
     * @param \Symfony\Component\Console\Output\OutputInterface $output
     * @param \YamlStandards\Result\Result[] $results
     * @return int
     */
    private function printOutput(OutputInterface $output, array $results): int
    {
        $output->writeln(PHP_EOL);

        foreach ($results as $result) {
            if ($result->getResultCode() !== Result::RESULT_CODE_OK) {
                $output->writeln(sprintf('FILE: %s', $result->getPathToFile()));
                $output->writeln('-------------------------------------------------');
                $output->writeln($result->getMessage() . PHP_EOL);

                if ($result->canBeFixedByFixer()) {
                    $output->writeln('<fg=red>This can be fixed by `--fix` option</fg=red>' . PHP_EOL);
                }
            }
        }

        return ResultService::getResultCodeByResults($results);
    }

    /**
     * @param string $pathToFile
     * @param string[] $pathToExcludedFiles
     * @return bool
     */
    private function isFileExcluded(string $pathToFile, array $pathToExcludedFiles): bool
    {
        return in_array($pathToFile, $pathToExcludedFiles, true);
    }

    /**
     * @param string $pathToFile
     * @param \YamlStandards\Model\Config\YamlStandardConfigSingleStandardData[] $yamlStandardConfigsSingleStandardData
     * @return \YamlStandards\Result\Result[]
     */
    private function fixFile(string $pathToFile, array $yamlStandardConfigsSingleStandardData): array
    {
        $fileResults = [];

        for ($round = 1; $round <= self::MAX_COUNT_OF_FIX_ROUNDS; $round++) {
            $fileContentBeforeRound = file_get_contents($pathToFile);

            foreach ($yamlStandardConfigsSingleStandardData as $yamlStandardConfigSingleCheckerData) {
                $fixer = $yamlStandardConfigSingleCheckerData->getFixer();

                if ($fixer === null) {
                    continue;
                }

                $result = $fixer->runFix($pathToFile, $pathToFile, $yamlStandardConfigSingleCheckerData->getStandardParametersData());

                // from next rounds report only what was fixed again
                if ($round === 1 || $result->getResultCode() !== Result::RESULT_CODE_OK) {
                    $fileResults[] = $result;
                }
            }

            if (file_get_contents($pathToFile) === $fileContentBeforeRound) {
                break;
            }
        }

        return $fileResults;
    }
}
