<?php

declare(strict_types=1);

namespace YamlStandards\Result;

class Result
{
    public const RESULT_CODE_OK = 0.0;
    public const RESULT_CODE_FIXED_INVALID_FILE_SYNTAX = 0.1;
    public const RESULT_CODE_INVALID_FILE_SYNTAX = 1.0;
    public const RESULT_CODE_GENERAL_ERROR = 2.0;
    public const RESULT_CODE_OK_AS_INTEGER = 0;

    /**
     * @param string $pathToFile
     * @param float $resultCode
     * @param string|null $message
     * @param bool $canBeFixedByFixer
     */
    public function __construct(
        private string $pathToFile,
        private float $resultCode,
        private ?string $message = null,
        private bool $canBeFixedByFixer = false,
    ) {
    }

    /**
     * @return string
     */
    public function getPathToFile(): string
    {
        return $this->pathToFile;
    }

    /**
     * @return float
     */
    public function getResultCode(): float
    {
        return $this->resultCode;
    }

    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * @return bool
     */
    public function canBeFixedByFixer(): bool
    {
        return $this->canBeFixedByFixer;
    }
}
