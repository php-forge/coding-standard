<?php

declare(strict_types=1);

namespace PHPForge\CodingStandard\Tests\Fixer;

use PhpCsFixer\Fixer\FunctionNotation\MethodArgumentSpaceFixer;
use PhpCsFixer\Tokenizer\Tokens;
use PhpCsFixer\WhitespacesFixerConfig;
use PHPForge\CodingStandard\Fixer\MultilineAssertionFixer;
use PHPForge\CodingStandard\Tests\Provider\MultilineAssertionFixerProvider;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use SplFileInfo;

/**
 * Unit tests for {@see MultilineAssertionFixer}, which writes PHPUnit assertions on several lines.
 *
 * {@see MultilineAssertionFixerProvider} for test case data providers.
 */
final class MultilineAssertionFixerTest extends TestCase
{
    public function testDefinitionSampleIsChangedByTheRule(): void
    {
        $fixer = new MultilineAssertionFixer();

        $sample = $fixer->getDefinition()->getCodeSamples()[0]->getCode();

        self::assertNotSame(
            $sample,
            self::fix($sample),
            'The sample of the definition must show a change.',
        );
        self::assertStringContainsString(
            'two or more arguments',
            $fixer->getDefinition()->getSummary(),
            'The summary must state when the rule applies.',
        );
    }

    #[DataProviderExternal(MultilineAssertionFixerProvider::class, 'untouched')]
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
        $fixer = new MultilineAssertionFixer();

        $fixer->setWhitespacesConfig(new WhitespacesFixerConfig('    ', "\r\n"));

        $tokens = Tokens::fromCode("<?php\r\nself::assertTrue(\$value, 'Message.');\r\n");

        $fixer->fix(new SplFileInfo(__FILE__), $tokens);

        self::assertSame(
            "<?php\r\nself::assertTrue(\r\n\$value, 'Message.',);\r\n",
            $tokens->generateCode(),
            'The inserted line break must be the configured one.',
        );
    }

    #[DataProviderExternal(MultilineAssertionFixerProvider::class, 'fixed')]
    public function testFixWritesOneArgumentOnEachLine(string $code, string $expected): void
    {
        self::assertSame(
            $expected,
            self::fix($code),
            'Each argument must be on its own line, with a comma after the last one.',
        );
        self::assertSame(
            $expected,
            self::fix($expected),
            'A second run must change nothing.',
        );
    }

    public function testIsCandidateOnlyWithAnIdentifier(): void
    {
        $fixer = new MultilineAssertionFixer();

        self::assertTrue(
            $fixer->isCandidate(Tokens::fromCode("<?php\nself::assertTrue(\$value);\n")),
            'A file with a call must be a candidate.',
        );
        self::assertFalse(
            $fixer->isCandidate(Tokens::fromCode("<?php\n\$value = 1;\n")),
            'A file without an identifier must not be a candidate.',
        );
    }

    public function testPriorityIsHigherThanTheRuleThatCompletesTheLayout(): void
    {
        self::assertGreaterThan(
            (new MethodArgumentSpaceFixer())->getPriority(),
            (new MultilineAssertionFixer())->getPriority(),
            'The rule must run before the one that puts each argument on its line.',
        );
    }

    /**
     * Applies the rule and then the shared rule that completes the layout, as ECS does by priority.
     */
    private static function fix(string $code): string
    {
        $tokens = Tokens::fromCode($code);
        $file = new SplFileInfo(__FILE__);

        $fixers = [
            new MultilineAssertionFixer(),
            new MethodArgumentSpaceFixer(),
        ];

        foreach ($fixers as $fixer) {
            $fixer->fix($file, $tokens);
        }

        return $tokens->generateCode();
    }
}
