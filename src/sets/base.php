<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\ClassNotation\{ClassDefinitionFixer, OrderedClassElementsFixer, OrderedTraitsFixer};
use PhpCsFixer\Fixer\Import\{NoUnusedImportsFixer, OrderedImportsFixer};
use PhpCsFixer\Fixer\LanguageConstruct\NullableTypeDeclarationFixer;
use PhpCsFixer\Fixer\Phpdoc\{
    PhpdocLineSpanFixer,
    PhpdocSeparationFixer,
    PhpdocSingleLineVarSpacingFixer,
    PhpdocTypesOrderFixer,
};
use PhpCsFixer\Fixer\PhpUnit\PhpUnitTestCaseStaticMethodCallsFixer;
use PhpCsFixer\Fixer\Strict\{DeclareStrictTypesFixer, StrictComparisonFixer, StrictParamFixer};
use PhpCsFixer\Fixer\StringNotation\SingleQuoteFixer;
use PhpCsFixer\Fixer\Whitespace\{BlankLineBeforeStatementFixer, HeredocIndentationFixer, NoExtraBlankLinesFixer};
use PHPForge\CodingStandard\Fixer\{ArrayLayoutFixer, MultilineAssertionFixer};
use Symplify\CodingStandard\Fixer\Annotation\RemovePropertyVariableNameDescriptionFixer;
use Symplify\CodingStandard\Fixer\Commenting\{FixParamNameTypoFixer, SingleLineInlineVarDocBlockFixer};
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withConfiguredRule(
        BlankLineBeforeStatementFixer::class,
        [
            'statements' => [
                'return',
                'throw',
                'try',
            ],
        ],
    )
    ->withConfiguredRule(
        ClassDefinitionFixer::class,
        ['space_before_parenthesis' => true],
    )
    ->withConfiguredRule(
        NoExtraBlankLinesFixer::class,
        [
            'tokens' => [
                'curly_brace_block',
                'extra',
            ],
        ],
    )
    ->withConfiguredRule(
        NullableTypeDeclarationFixer::class,
        ['syntax' => 'union'],
    )
    ->withConfiguredRule(
        OrderedClassElementsFixer::class,
        [
            'order' => [
                'use_trait',
                'constant_public',
                'constant_protected',
                'constant_private',
                'case',
                'property_public',
                'property_protected',
                'property_private',
                'construct',
                'destruct',
                'magic',
                'method_public_abstract',
                'method_protected_abstract',
                'method_public',
                'method_protected',
                'method_private',
            ],
            'sort_algorithm' => 'alpha',
        ],
    )
    ->withConfiguredRule(
        OrderedImportsFixer::class,
        [
            'imports_order' => [
                'class',
                'function',
                'const',
            ],
            'sort_algorithm' => 'alpha',
        ],
    )
    ->withConfiguredRule(
        PhpdocLineSpanFixer::class,
        [
            'other' => 'multi',
            'trait_import' => 'multi',
        ],
    )
    ->withConfiguredRule(
        PhpdocTypesOrderFixer::class,
        [
            'sort_algorithm' => 'none',
            'null_adjustment' => 'always_last',
        ],
    )
    ->withConfiguredRule(
        PhpUnitTestCaseStaticMethodCallsFixer::class,
        ['call_type' => 'self'],
    )
    ->withFileExtensions(['php'])
    ->withPreparedSets(
        perCs: true,
        cleanCode: true,
        comments: true,
        docblocks: true,
        namespaces: true,
    )
    ->withRules(
        [
            ArrayLayoutFixer::class,
            DeclareStrictTypesFixer::class,
            MultilineAssertionFixer::class,
            NoUnusedImportsFixer::class,
            OrderedTraitsFixer::class,
            PhpdocSeparationFixer::class,
            PhpdocSingleLineVarSpacingFixer::class,
            SingleQuoteFixer::class,
            StrictComparisonFixer::class,
            StrictParamFixer::class,
        ],
    )
    ->withSkip(
        [
            FixParamNameTypoFixer::class,
            HeredocIndentationFixer::class,
            RemovePropertyVariableNameDescriptionFixer::class,
            SingleLineInlineVarDocBlockFixer::class,
        ],
    );
