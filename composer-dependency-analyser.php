<?php

declare(strict_types=1);

/**
 * Copyright (c) 2018-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/composer-normalize
 */

use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // Composer provides its own classes when it runs the plugin.
    ->ignoreErrorsOnPackage(
        'composer/composer',
        [
            ComposerDependencyAnalyser\Config\ErrorType::DEV_DEPENDENCY_IN_PROD,
        ],
    )
    // The package is not used directly.
    ->ignoreErrorsOnPackage(
        'justinrainbow/json-schema',
        [
            ComposerDependencyAnalyser\Config\ErrorType::UNUSED_DEPENDENCY,
        ],
    )
    // Composer provides the classes when it runs the plugin.
    ->ignoreErrorsOnPackage(
        'symfony/console',
        [
            ComposerDependencyAnalyser\Config\ErrorType::SHADOW_DEPENDENCY,
        ],
    );
