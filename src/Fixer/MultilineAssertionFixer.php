<?php

declare(strict_types=1);

namespace PHPForge\CodingStandard\Fixer;

use PhpCsFixer\AbstractFixer;
use PhpCsFixer\Fixer\WhitespacesAwareFixerInterface;
use PhpCsFixer\FixerDefinition\{CodeSample, FixerDefinition, FixerDefinitionInterface};
use PhpCsFixer\Tokenizer\Analyzer\ArgumentsAnalyzer;
use PhpCsFixer\Tokenizer\{Token, Tokens};
use SplFileInfo;

use function count;
use function in_array;
use function str_contains;
use function strncasecmp;
use function strtolower;

/**
 * Starts the arguments of a PHPUnit assertion on a new line when the call has two or more arguments.
 *
 * It applies to `self::assert*()`, `static::assert*()` and `$this->assert*()`. The fixer breaks the line after the
 * opening parenthesis and adds the comma after the last argument; `method_argument_space` then puts one argument on
 * each line, so that rule must be enabled, as it is in the shared sets.
 */
final class MultilineAssertionFixer extends AbstractFixer implements WhitespacesAwareFixerInterface
{
    /**
     * Describes the rule with a sample that it changes.
     */
    public function getDefinition(): FixerDefinitionInterface
    {
        return new FixerDefinition(
            'A PHPUnit assertion with two or more arguments must have its arguments on separate lines.',
            [new CodeSample("<?php\nself::assertSame('a', \$value, 'Value must match.');\n")],
        );
    }

    /**
     * Runs before `method_argument_space` (30), which completes the layout of the call this fixer opens.
     */
    public function getPriority(): int
    {
        return 31;
    }

    /**
     * Tells whether the file can hold a call for this rule.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     */
    public function isCandidate(Tokens $tokens): bool
    {
        return $tokens->isTokenKindFound(T_STRING);
    }

    /**
     * Breaks the line after the opening parenthesis of each assertion and adds the comma after its last argument.
     *
     * @param SplFileInfo $file File being fixed.
     * @param Tokens<Token> $tokens Tokens of the file.
     */
    protected function applyFix(SplFileInfo $file, Tokens $tokens): void
    {
        $arguments = new ArgumentsAnalyzer();

        for ($index = $tokens->count() - 1; $index > 0; $index--) {
            if ($this->isAssertion($tokens, $index) === false) {
                continue;
            }

            $open = $tokens->getNextMeaningfulToken($index);

            if ($open === null || $tokens[$open]->equals('(') === false) {
                continue;
            }

            $close = $tokens->findBlockEnd(Tokens::BLOCK_TYPE_PARENTHESIS_BRACE, $open);

            if (count($arguments->getArguments($tokens, $open, $close)) < 2) {
                continue;
            }

            $last = $tokens->getPrevMeaningfulToken($close);

            // the comma goes in first, at the higher index, so the index of the opening parenthesis stays valid
            if ($last !== null && $tokens[$last]->equals(',') === false) {
                $tokens->insertAt($last + 1, new Token(','));
            }

            $next = $tokens[$open + 1];

            if ($next->isWhitespace() === false) {
                $tokens->insertAt(
                    $open + 1,
                    new Token(
                        [
                            T_WHITESPACE,
                            $this->whitespacesConfig->getLineEnding(),
                        ],
                    ),
                );
            } elseif (str_contains($next->getContent(), "\n") === false) {
                $tokens[$open + 1] = new Token(
                    [
                        T_WHITESPACE,
                        $this->whitespacesConfig->getLineEnding(),
                    ],
                );
            }
        }
    }

    /**
     * Tells whether the token names an assertion called on `self`, `static` or `$this`.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token to check.
     */
    private function isAssertion(Tokens $tokens, int $index): bool
    {
        $token = $tokens[$index];

        if ($token->isGivenKind(T_STRING) === false || strncasecmp($token->getContent(), 'assert', 6) !== 0) {
            return false;
        }

        $operator = $tokens->getPrevMeaningfulToken($index);
        $receiver = $operator === null ? null : $tokens->getPrevMeaningfulToken($operator);

        if ($operator === null || $receiver === null) {
            return false;
        }

        if ($tokens[$operator]->isGivenKind(T_DOUBLE_COLON)) {
            return in_array(
                strtolower($tokens[$receiver]->getContent()),
                [
                    'self',
                    'static',
                ],
                true,
            );
        }

        return $tokens[$operator]->isObjectOperator() && $tokens[$receiver]->equals(
            [
                T_VARIABLE,
                '$this',
            ],
        );
    }
}
