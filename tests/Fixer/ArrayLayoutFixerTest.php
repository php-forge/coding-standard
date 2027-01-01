<?php

declare(strict_types=1);

namespace PHPForge\CodingStandard\Tests\Fixer;

use PhpCsFixer\Fixer\FunctionNotation\MethodArgumentSpaceFixer;
use PhpCsFixer\Fixer\Whitespace\ArrayIndentationFixer;
use PhpCsFixer\Tokenizer\Tokens;
use PhpCsFixer\WhitespacesFixerConfig;
use PHPForge\CodingStandard\Fixer\ArrayLayoutFixer;
use PHPForge\CodingStandard\Tests\Provider\ArrayLayoutFixerProvider;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use SplFileInfo;

/**
 * Unit tests for {@see ArrayLayoutFixer}, which writes an array on one line or on one line for each element.
 *
 * {@see ArrayLayoutFixerProvider} for test case data providers.
 */
final class ArrayLayoutFixerTest extends TestCase
{
    public function testDefinitionSampleIsChangedByTheRule(): void
    {
        $fixer = new ArrayLayoutFixer();

        $sample = $fixer
            ->getDefinition()
            ->getCodeSamples()[0]
            ->getCode();

        self::assertNotSame(
            $sample,
            self::fix($sample),
            'The sample of the definition must show a change.',
        );
        self::assertStringContainsString(
            'one element',
            $fixer->getDefinition()->getSummary(),
            'The summary must state when the rule applies.',
        );
    }

    public function testFixJoinsOneElementUpToTheLineLength(): void
    {
        $value = str_repeat('a', 120 - strlen("\$a = ['x' => ''];"));

        self::assertSame(
            "<?php\n\$a = ['x' => '{$value}'];",
            self::fix("<?php\n\$a = [\n    'x' => '{$value}',\n];"),
            "A joined line of '120' characters must be accepted.",
        );
        self::assertSame(
            "<?php\n\$a = [\n    'x' => '{$value}a',\n];",
            self::fix("<?php\n\$a = [\n    'x' => '{$value}a',\n];"),
            "A joined line of '121' characters must be rejected.",
        );
    }

    public function testFixJoinsOneElementUpToTheLineLengthWithWindowsLineEndings(): void
    {
        $value = str_repeat('a', 120 - strlen("\$a = ['x' => ''];"));

        $fixer = new ArrayLayoutFixer();

        $tokens = Tokens::fromCode("<?php\r\n\$a = [\r\n    'x' => '{$value}',\r\n];\r\n");

        $fixer->fix(new SplFileInfo(__FILE__), $tokens);

        self::assertSame(
            "<?php\r\n\$a = ['x' => '{$value}'];\r\n",
            $tokens->generateCode(),
            "The '\\r' of the line ending must not count as a character of the line.",
        );
    }

    #[DataProviderExternal(ArrayLayoutFixerProvider::class, 'untouched')]
    public function testFixLeavesOtherCodeAsItIs(string $code): void
    {
        self::assertSame(
            $code,
            self::fix($code),
            'Code outside the rule must stay unchanged.',
        );
    }

    public function testFixUsesTheConfiguredLineEnding(): void
    {
        $fixer = new ArrayLayoutFixer();

        $fixer->setWhitespacesConfig(new WhitespacesFixerConfig('    ', "\r\n"));

        $tokens = Tokens::fromCode("<?php\r\n\$a = [1, 2];\r\n");

        $fixer->fix(new SplFileInfo(__FILE__), $tokens);

        self::assertSame(
            "<?php\r\n\$a = [\r\n1,\r\n2,\r\n];\r\n",
            $tokens->generateCode(),
            'The inserted line breaks must be the configured ones.',
        );
    }

    #[DataProviderExternal(ArrayLayoutFixerProvider::class, 'fixed')]
    public function testFixWritesTheArrayByItsNumberOfElements(string $code, string $expected): void
    {
        self::assertSame(
            $expected,
            self::fix($code),
            'One element must be on one line, and more elements on one line each.',
        );
        self::assertSame(
            $expected,
            self::fix($expected),
            'A second run must change nothing.',
        );
    }

    public function testIsCandidateOnlyWithAShortArray(): void
    {
        $fixer = new ArrayLayoutFixer();

        self::assertTrue(
            $fixer->isCandidate(Tokens::fromCode("<?php\n\$a = [1];\n")),
            'A file with a short array must be a candidate.',
        );
        self::assertFalse(
            $fixer->isCandidate(Tokens::fromCode("<?php\n[\$a] = \$b;\n")),
            'A file with destructuring only must not be a candidate.',
        );
    }

    public function testPriorityIsHigherThanTheRulesThatCompleteTheLayout(): void
    {
        $priority = (new ArrayLayoutFixer())->getPriority();

        self::assertGreaterThan(
            (new ArrayIndentationFixer())->getPriority(),
            $priority,
            'The rule must run before the one that indents the elements.',
        );
        self::assertGreaterThan(
            (new MethodArgumentSpaceFixer())->getPriority(),
            $priority,
            'The rule must run before the one that places the arguments of a call.',
        );
    }

    /**
     * Applies the rule and the shared rules that complete the layout until the code is stable, as ECS does.
     */
    private static function fix(string $code): string
    {
        $file = new SplFileInfo(__FILE__);

        do {
            $previous = $code;
            $tokens = Tokens::fromCode($code);

            foreach ([
                new ArrayLayoutFixer(),
                new MethodArgumentSpaceFixer(),
                new ArrayIndentationFixer(),
            ] as $fixer) {
                $fixer->fix($file, $tokens);
            }

            $code = $tokens->generateCode();
        } while ($code !== $previous);

        return $code;
    }
}
