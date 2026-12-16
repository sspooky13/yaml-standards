<?php

declare(strict_types=1);

namespace YamlStandards\Model\Config;

class StandardParametersData
{
    /**
     * @param int $depth
     * @param int $indents
     * @param int $level
     * @param string $serviceAliasingType
     * @param string $indentsCommentsWithoutParent
     * @param string[] $alphabeticalPrioritizedKeys
     * @param bool $ignoreCommentsIndent
     * @param string $serviceArgumentType
     */
    public function __construct(
        private int $depth,
        private int $indents,
        private int $level,
        private string $serviceAliasingType,
        private string $indentsCommentsWithoutParent,
        private array $alphabeticalPrioritizedKeys,
        private bool $ignoreCommentsIndent,
        private string $serviceArgumentType,
    ) {
    }

    /**
     * @return int
     */
    public function getDepth(): int
    {
        return $this->depth;
    }

    /**
     * @return int
     */
    public function getIndents(): int
    {
        return $this->indents;
    }

    /**
     * @return int
     */
    public function getLevel(): int
    {
        return $this->level;
    }

    /**
     * @return string
     */
    public function getServiceAliasingType(): string
    {
        return $this->serviceAliasingType;
    }

    /**
     * @return string
     */
    public function getIndentsCommentsWithoutParent(): string
    {
        return $this->indentsCommentsWithoutParent;
    }

    /**
     * @return string[]
     */
    public function getAlphabeticalPrioritizedKeys(): array
    {
        return $this->alphabeticalPrioritizedKeys;
    }

    /**
     * @return bool
     */
    public function isIgnoreCommentsIndent(): bool
    {
        return $this->ignoreCommentsIndent;
    }

    /**
     * @return string
     */
    public function getServiceArgumentType(): string
    {
        return $this->serviceArgumentType;
    }
}
