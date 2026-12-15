<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\PostRector\Rector\NameImportingPostRector;
use Rector\TypeDeclaration\Rector\ClassLike\AddVoidReturnTypeWhereNoReturnRector;
use Rector\ValueObject\PhpVersion;
use Ssch\TYPO3Rector\Configuration\Typo3Option;
use Ssch\TYPO3Rector\Set\Typo3LevelSetList;
use Ssch\TYPO3Rector\Set\Typo3SetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__,
    ])
    ->withPhpSets()
    // This applies changes we don't want during a PHP update – keep for reference
    ->withSets([
        Typo3SetList::CODE_QUALITY,
        Typo3SetList::GENERAL,
        Typo3LevelSetList::UP_TO_TYPO3_14,
    ])
    ->withPHPStanConfigs([
        Typo3Option::PHPSTAN_FOR_RECTOR_PATH,
    ])
    ->withRules([
        AddVoidReturnTypeWhereNoReturnRector::class,
    ])
    ->withPhpVersion(PhpVersion::PHP_84)
    ->withSkip([
        // @see https://github.com/sabbelasichon/typo3-rector/issues/2536
        __DIR__ . '/.Build/',
        __DIR__ . '/build/',
        __DIR__ . '/config/',
        __DIR__ . '/**/Configuration/ExtensionBuilder/*',
        __DIR__ . '/var/',
        __DIR__ . '/**/Resources/*',
        NameImportingPostRector::class => [
            'ClassAliasMap.php',
        ],
    ])
;
