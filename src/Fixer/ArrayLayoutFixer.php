<?php

declare(strict_types=1);

namespace PHPForge\CodingStandard\Fixer;

use PhpCsFixer\AbstractFixer;
use PhpCsFixer\Fixer\WhitespacesAwareFixerInterface;
use PhpCsFixer\FixerDefinition\{CodeSample, FixerDefinition, FixerDefinitionInterface};
use PhpCsFixer\Tokenizer\{CT, Token, Tokens};
use SplFileInfo;

use function count;
use function rtrim;
use function str_contains;
use function strlen;
use function strpos;
use function strrpos;
use function substr;

/**
 * Writes an array with one element on one line, and an array with more elements on several lines.
 *
 * An array with two or more elements gets one element on each line and a comma after the last one. An array with one
 * element that spans several lines is joined when the line stays within {@see LINE_LENGTH} characters and the array has
 * no comment and no value of several lines, such as a nested array with two elements or a closure. Otherwise its
 * element gets its own lines, so `[[1, 2]]` does not keep its brackets together. Nested arrays follow
 * the same rule. The fixer reads short arrays only. It leaves as they are destructuring, the arrays of an attribute,
 * such as `#[TestWith(['a', 'b'])]`, the arrays in the parentheses of a control structure, such as
 * `foreach (['a', 'b'] as $item)`, and the arrays that are a branch of a ternary, such as
 * `$first ? [$a, $b] : [$b, $a]`.
 *
 * A call that receives an array of several lines gets one argument on each line. The fixer decides the line breaks;
 * `array_indentation` indents the elements and `method_argument_space` places the arguments, so both rules must be
 * enabled, as they are in the shared sets.
 */
final class ArrayLayoutFixer extends AbstractFixer implements WhitespacesAwareFixerInterface
{
    /**
     * Kinds of the token before the parentheses of a call or of a declaration with parameters.
     */
    private const CALLABLE_KINDS = [
        CT::T_DYNAMIC_PROP_BRACE_CLOSE,
        CT::T_DYNAMIC_VAR_BRACE_CLOSE,
        T_FN,
        T_FUNCTION,
        T_NAME_FULLY_QUALIFIED,
        T_NAME_QUALIFIED,
        T_STATIC,
        T_STRING,
        T_VARIABLE,
    ];
    /**
     * Keywords whose parentheses hold a condition or a loop, where an array stays as it is written.
     */
    private const CONTROL_KINDS = [
        T_ELSEIF,
        T_FOR,
        T_FOREACH,
        T_IF,
        T_MATCH,
        T_SWITCH,
        T_WHILE,
    ];
    /**
     * Longest line that a joined array may produce.
     */
    private const LINE_LENGTH = 120;

    /**
     * Describes the rule with a sample that it changes.
     */
    public function getDefinition(): FixerDefinitionInterface
    {
        return new FixerDefinition(
            'An array with one element must be on one line, and an array with more elements on several lines.',
            [new CodeSample("<?php\n\$options = ['class' => 'btn', 'title' => 'Save'];\n")],
        );
    }

    /**
     * Runs before `array_indentation` (29), which indents the elements this fixer places.
     */
    public function getPriority(): int
    {
        return 31;
    }

    /**
     * Tells whether the file has a short array.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     */
    public function isCandidate(Tokens $tokens): bool
    {
        return $tokens->isTokenKindFound(CT::T_ARRAY_SQUARE_BRACE_OPEN);
    }

    /**
     * Lays out every array, the inner ones first, so an outer array sees the final shape of its values.
     *
     * @param SplFileInfo $file File being fixed.
     * @param Tokens<Token> $tokens Tokens of the file.
     */
    protected function applyFix(SplFileInfo $file, Tokens $tokens): void
    {
        for ($open = $tokens->count() - 1; $open > 0; $open--) {
            if (
                $tokens[$open]->isGivenKind(CT::T_ARRAY_SQUARE_BRACE_OPEN) === false
                || $this->inAttribute($tokens, $open)
                || $this->inControlStructure($tokens, $open)
                || $this->inTernary($tokens, $open)
            ) {
                continue;
            }

            $close = $tokens->findBlockEnd(Tokens::BLOCK_TYPE_ARRAY_SQUARE_BRACE, $open);
            $last = $tokens->getPrevMeaningfulToken($close);

            if ($last === null || $last === $open) {
                continue;
            }

            $commas = $this->commas($tokens, $open, $close);
            $hasTrailingComma = $tokens[$last]->equals(',');

            if (count($commas) + ($hasTrailingComma ? 0 : 1) > 1) {
                $this->split($tokens, $open, $close, $last, $commas);

                // a token inserted before the array moves it, so the loop visits the same tokens again
                $open += $this->splitCall($tokens, $open);
            } elseif ($this->canJoin($tokens, $open, $close, $last)) {
                $this->join($tokens, $open, $close, $last);
            } elseif (str_contains($tokens->generatePartialCode($open, $close), "\n")) {
                // one element that does not fit on the line of the array gets its own lines, as several elements do
                $this->split($tokens, $open, $close, $last, $commas);

                $open += $this->splitCall($tokens, $open);
            }
        }

        $tokens->clearEmptyTokens();
    }

    /**
     * Returns the index of the parenthesis that encloses the token directly, or `null` when another block does.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token.
     */
    private function argumentsStart(Tokens $tokens, int $index): int|null
    {
        $start = $this->blockStart($tokens, $index);

        return $start !== null && $tokens[$start]->equals('(') ? $start : null;
    }

    /**
     * Returns the index of the token that opens the block around the token, or `null` outside any block.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token.
     */
    private function blockStart(Tokens $tokens, int $index): int|null
    {
        for ($previous = $index - 1; $previous > 0; $previous--) {
            $block = Tokens::detectBlockType($tokens[$previous]);

            if ($block === null) {
                continue;
            }

            if ($block['isStart']) {
                return $previous;
            }

            $previous = $tokens->findBlockStart($block['type'], $previous);
        }

        return null;
    }

    /**
     * Tells whether the array of one element spans several lines and fits on one.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $open Index of the opening bracket.
     * @param int $close Index of the closing bracket.
     * @param int $last Index of the last meaningful token inside the array.
     */
    private function canJoin(Tokens $tokens, int $open, int $close, int $last): bool
    {
        // an array that reaches this point has an element, so both tokens exist
        $first = $tokens->getNextMeaningfulToken($open) ?? $close;
        $end = $tokens[$last]->equals(',') ? $tokens->getPrevMeaningfulToken($last) ?? $open : $last;

        $element = '';

        for ($index = $open + 1; $index < $close; $index++) {
            if ($tokens[$index]->isComment()) {
                return false;
            }

            if ($index >= $first && $index <= $end) {
                $element .= $tokens[$index]->getContent();
            }
        }

        if (str_contains($element, "\n") || str_contains($tokens->generatePartialCode($open, $close), "\n") === false) {
            return false;
        }

        $length = strlen($this->lineBefore($tokens, $open)) + strlen("[{$element}]")
            + strlen($this->lineAfter($tokens, $close));

        return $length <= self::LINE_LENGTH;
    }

    /**
     * Returns the indexes of the commas that separate the elements of the array.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $open Index of the opening bracket.
     * @param int $close Index of the closing bracket.
     *
     * @return list<int> Indexes of the commas, in order.
     */
    private function commas(Tokens $tokens, int $open, int $close): array
    {
        $commas = [];

        for ($index = $open + 1; $index < $close; $index++) {
            $block = Tokens::detectBlockType($tokens[$index]);

            if ($block !== null && $block['isStart']) {
                $index = $tokens->findBlockEnd($block['type'], $index);
            } elseif ($tokens[$index]->equals(',')) {
                $commas[] = $index;
            }
        }

        return $commas;
    }

    /**
     * Tells whether the token is in an attribute, such as `#[TestWith(['a', 'b'])]`.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token.
     */
    private function inAttribute(Tokens $tokens, int $index): bool
    {
        for ($start = $this->blockStart($tokens, $index); $start !== null; $start = $this->blockStart($tokens, $start)) {
            if ($tokens[$start]->isGivenKind(T_ATTRIBUTE)) {
                return true;
            }

            if ($tokens[$start]->equals('{')) {
                return false;
            }
        }

        return false;
    }

    /**
     * Tells whether the token is in the parentheses of a control structure, such as those of `foreach`.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token.
     */
    private function inControlStructure(Tokens $tokens, int $index): bool
    {
        for ($start = $this->blockStart($tokens, $index); $start !== null; $start = $this->blockStart($tokens, $start)) {
            if ($tokens[$start]->equals('{')) {
                return false;
            }

            $keyword = $tokens->getPrevMeaningfulToken($start);

            if ($keyword !== null && $tokens[$start]->equals('(') && $tokens[$keyword]->isGivenKind(self::CONTROL_KINDS)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Tells whether the token is a branch of a ternary, or is in an array or in parentheses that are one.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token.
     */
    private function inTernary(Tokens $tokens, int $index): bool
    {
        for ($start = $index; $start !== null; $start = $this->blockStart($tokens, $start)) {
            if ($tokens[$start]->equals('{')) {
                return false;
            }

            $operator = $tokens->getPrevMeaningfulToken($start);

            if ($operator !== null && $tokens[$operator]->equalsAny(['?', ':'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Writes the array of one element on one line, without the comma after it.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $open Index of the opening bracket.
     * @param int $close Index of the closing bracket.
     * @param int $last Index of the last meaningful token inside the array.
     */
    private function join(Tokens $tokens, int $open, int $close, int $last): void
    {
        if ($tokens[$close - 1]->isWhitespace()) {
            $tokens->clearAt($close - 1);
        }

        if ($tokens[$last]->equals(',')) {
            $tokens->clearAt($last);

            if ($tokens[$last - 1]->isWhitespace()) {
                $tokens->clearAt($last - 1);
            }
        }

        if ($tokens[$open + 1]->isWhitespace()) {
            $tokens->clearAt($open + 1);
        }
    }

    /**
     * Returns the text between the token and the end of its line.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token.
     */
    private function lineAfter(Tokens $tokens, int $index): string
    {
        $line = '';

        for ($next = $index + 1, $count = $tokens->count(); $next < $count; $next++) {
            $content = $tokens[$next]->getContent();
            $end = strpos($content, "\n");

            if ($end !== false) {
                // the `\r` of a Windows line ending is not part of the line
                return $line . rtrim(substr($content, 0, $end), "\r");
            }

            $line .= $content;
        }

        return $line;
    }

    /**
     * Returns the text between the start of the line of the token and the token.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token.
     */
    private function lineBefore(Tokens $tokens, int $index): string
    {
        $line = '';

        for ($previous = $index - 1; $previous >= 0; $previous--) {
            $content = $tokens[$previous]->getContent();

            $start = strrpos($content, "\n");

            if ($start !== false) {
                return substr($content, $start + 1) . $line;
            }

            $line = $content . $line;
        }

        return $line;
    }

    /**
     * Ends the line after the token, or after the comment that follows it on the same line.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $index Index of the token that ends its line.
     */
    private function newLineAfter(Tokens $tokens, int $index): void
    {
        $next = $tokens[$index + 1];
        $lineEnding = new Token(
            [
                T_WHITESPACE,
                $this->whitespacesConfig->getLineEnding(),
            ],
        );

        if ($next->isComment()) {
            $this->newLineAfter($tokens, $index + 1);
        } elseif ($next->isWhitespace() === false) {
            $tokens->insertAt($index + 1, $lineEnding);
        } elseif (str_contains($next->getContent(), "\n") === false) {
            if ($tokens[$index + 2]->isComment()) {
                $this->newLineAfter($tokens, $index + 2);
            } else {
                $tokens[$index + 1] = $lineEnding;
            }
        }
    }

    /**
     * Writes each element of the array on its own line, with a comma after the last one.
     *
     * The changes go from the end of the array to its start, so the indexes still to visit stay valid.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $open Index of the opening bracket.
     * @param int $close Index of the closing bracket.
     * @param int $last Index of the last meaningful token inside the array.
     * @param list<int> $commas Indexes of the commas that separate the elements.
     */
    private function split(Tokens $tokens, int $open, int $close, int $last, array $commas): void
    {
        $this->newLineAfter($tokens, $tokens[$close - 1]->isWhitespace() ? $close - 2 : $close - 1);

        if ($tokens[$last]->equals(',') === false) {
            $tokens->insertAt($last + 1, new Token(','));
        }

        for ($position = count($commas) - 1; $position >= 0; $position--) {
            if ($commas[$position] !== $last) {
                $this->newLineAfter($tokens, $commas[$position]);
            }
        }

        $this->newLineAfter($tokens, $open);
    }

    /**
     * Starts the arguments of the call that receives the array on a new line, with a comma after the last one.
     *
     * An array of several lines does not share its lines with the other arguments: `method_argument_space` then puts
     * one argument on each line. A control structure, such as `foreach`, keeps its parentheses as they are.
     *
     * @param Tokens<Token> $tokens Tokens of the file.
     * @param int $open Index of the opening bracket of the array.
     *
     * @return int Number of tokens inserted before the array.
     */
    private function splitCall(Tokens $tokens, int $open): int
    {
        $inserted = 0;
        $lineEnding = new Token(
            [
                T_WHITESPACE,
                $this->whitespacesConfig->getLineEnding(),
            ],
        );

        // a call that spans several lines is an argument of several lines for the call around it
        for ($start = $this->argumentsStart($tokens, $open); $start !== null; $start = $this->argumentsStart($tokens, $start)) {
            $name = $tokens->getPrevMeaningfulToken($start);
            $next = $tokens[$start + 1];

            if (
                $name === null
                || ($tokens[$name]->isGivenKind(self::CALLABLE_KINDS) === false && $tokens[$name]->equalsAny(
                    [
                        ')',
                        ']',
                    ],
                ) === false)
            ) {
                break;
            }

            if ($next->isWhitespace() && str_contains($next->getContent(), "\n")) {
                // this call has its arguments on several lines already, but the call around it may not
                continue;
            }

            $last = $tokens->getPrevMeaningfulToken(
                $tokens->findBlockEnd(Tokens::BLOCK_TYPE_PARENTHESIS_BRACE, $start),
            );

            if ($last !== null && $tokens[$last]->equals(',') === false) {
                $tokens->insertAt($last + 1, new Token(','));
            }

            if ($next->isWhitespace()) {
                $tokens[$start + 1] = $lineEnding;
            } else {
                $tokens->insertAt($start + 1, $lineEnding);

                $inserted++;
            }
        }

        return $inserted;
    }
}
