<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\ArrayNotation\{ArraySyntaxFixer, NoWhitespaceBeforeCommaInArrayFixer, NormalizeIndexBraceFixer};
use PhpCsFixer\Fixer\Basic\OctalNotationFixer;
use PhpCsFixer\Fixer\CastNotation\{NoUnsetCastFixer, ShortScalarCastFixer};
use PhpCsFixer\Fixer\ClassNotation\ModifierKeywordsFixer;
use PhpCsFixer\Fixer\ControlStructure\TrailingCommaInMultilineFixer;
use PhpCsFixer\Fixer\FunctionNotation\MethodArgumentSpaceFixer;
use PhpCsFixer\Fixer\ListNotation\ListSyntaxFixer;
use PhpCsFixer\Fixer\NamespaceNotation\CleanNamespaceFixer;
use PhpCsFixer\Fixer\Operator\{AssignNullCoalescingToCoalesceEqualFixer, TernaryToNullCoalescingFixer};
use Symplify\EasyCodingStandard\Config\ECSConfig;

/**
 * Non-risky PHP 8.1 migration rules from PHP-CS-Fixer's `@PHP8x1Migration` set, without `HeredocIndentationFixer`.
 *
 * That fixer indents from the line of the opening marker, so it moves heredoc bodies already placed one level inside
 * their statement, as PER-CS 3.0 requires.
 */
return ECSConfig::configure()
    ->withConfiguredRule(
        MethodArgumentSpaceFixer::class,
        ['after_heredoc' => true],
    )
    ->withConfiguredRule(
        NoWhitespaceBeforeCommaInArrayFixer::class,
        ['after_heredoc' => true],
    )
    ->withConfiguredRule(
        TrailingCommaInMultilineFixer::class,
        ['after_heredoc' => true],
    )
    ->withRules(
        [
            ArraySyntaxFixer::class,
            AssignNullCoalescingToCoalesceEqualFixer::class,
            CleanNamespaceFixer::class,
            ListSyntaxFixer::class,
            ModifierKeywordsFixer::class,
            NormalizeIndexBraceFixer::class,
            NoUnsetCastFixer::class,
            OctalNotationFixer::class,
            ShortScalarCastFixer::class,
            TernaryToNullCoalescingFixer::class,
        ],
    );
