<?php

declare(strict_types=1);

namespace YamlStandards\Model\Component;

use SebastianBergmann\Diff\Differ;
use SebastianBergmann\Diff\Output\StrictUnifiedDiffOutputBuilder;

class DifferFactory
{
    /**
     * StrictUnifiedDiffOutputBuilder is used because UnifiedDiffOutputBuilder was removed in sebastian/diff version 9
     *
     * @return \SebastianBergmann\Diff\Differ
     */
    public static function create(): Differ
    {
        return new Differ(new StrictUnifiedDiffOutputBuilder([
            'fromFile' => 'Original',
            'toFile' => 'New',
        ]));
    }
}
