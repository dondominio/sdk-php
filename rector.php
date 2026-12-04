<?php

declare(strict_types=1);

use Rector\Caching\ValueObject\Storage\FileCacheStorage;
use Rector\CodeQuality\Rector\BooleanNot\NegatedAndsToPositiveOrsRector;
use Rector\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector;
use Rector\CodingStyle\Rector\ClassLike\NewlineBetweenClassLikeStmtsRector;
use Rector\CodingStyle\Rector\ClassMethod\NewlineBeforeNewAssignSetRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPromotedPropertyRector;
use Rector\DeadCode\Rector\Stmt\RemoveNextSameValueConditionRector;
use Rector\Php53\Rector\Ternary\TernaryToElvisRector;
use Rector\Php70\Rector\FuncCall\RandomFunctionRector;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;

return RectorConfig::configure()
    ->withImportNames(importShortClasses: false)
    ->withCache(__DIR__.'/.cache/rector/', FileCacheStorage::class)
    ->withParallel(timeoutSeconds: 500, maxNumberOfProcess: 24, jobSize: 20)
    ->withFileExtensions(['php'])
    ->withPreparedSets(
        deadCode: true,
        typeDeclarations: true,
        typeDeclarationDocblocks: false, // el override.. nofunciona bien
        privatization: true,
        codeQuality: true,
        codingStyle: true,
        rectorPreset: true,
        naming: false,
        namedArgs: false, // AddNameToBooleanArgumentRector
    )
    ->withRealPathReporting(true)
    ->reportUnusedSkips()
    ->withPhpSets(php84: true)
    ->withRootFiles()
    ->withPaths([
        __DIR__.'/src/',
    ])
    ->withRules([])
    ->withSkip([
        NewlineBeforeNewAssignSetRector::class, // no hace falta, muchos espaciosa innecesarios
        NewlineBetweenClassLikeStmtsRector::class, // no hace falta, muchos espacios innecesarios

        RemoveNextSameValueConditionRector::class, // comprobar esto, no debería ser necesario

        RemoveUnusedPromotedPropertyRector::class,

        SimplifyIfReturnBoolRector::class, // simplifica ifs, Shortens if return false/true to direct return

        TernaryToElvisRector::class, // no permitido php php-cs-fixer
        RandomFunctionRector::class, // lo modifica el php-cs-fixer
        NegatedAndsToPositiveOrsRector::class, // dificultat en según que expresiones if negate

        ClassPropertyAssignToConstructorPromotionRector::class, // renombra el parámetro público $response de Response::__construct
    ])
;
