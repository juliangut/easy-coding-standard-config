<?php

/*
 * (c) 2021-2026 Julián Gutiérrez <juliangut@gmail.com>
 *
 * @license BSD-3-Clause
 * @link https://github.com/juliangut/easy-coding-standard-config
 */

declare(strict_types=1);

namespace Jgut\ECS\Config;

use SlevomatCodingStandard\Sniffs\ControlStructures\RequireMultiLineTernaryOperatorSniff;
use SlevomatCodingStandard\Sniffs\ControlStructures\RequireShortTernaryOperatorSniff;

class ConfigSet86 extends ConfigSet85
{
    protected function getRequiredPhpVersion(): string
    {
        return '8.6.0';
    }

    protected function getRules(): array
    {
        return array_merge(
            parent::getRules(),
            [
                // Slevomat 8.32 crashes on partial function application "?" placeholders
                // Temporary, remove once fixed in slevomat/coding-standard
                RequireMultiLineTernaryOperatorSniff::class => false,
                RequireShortTernaryOperatorSniff::class => false,
            ],
        );
    }
}
