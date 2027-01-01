<?php

declare(strict_types=1);

namespace PHPForge\CodingStandard\Tests\Provider;

/**
 * Data provider for {@see \PHPForge\CodingStandard\Tests\Fixer\MultilineAssertionFixerTest} test cases.
 */
final class MultilineAssertionFixerProvider
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function fixed(): array
    {
        return [
            'first-class callable argument' => [
                <<<'PHP'
                <?php
                self::assertSame(array_map(strtoupper(...), ['a']), $value, 'Message.');
                PHP,
                <<<'PHP'
                <?php
                self::assertSame(
                    array_map(strtoupper(...), ['a']),
                    $value,
                    'Message.',
                );
                PHP,
            ],
            'heredoc as first argument' => [
                <<<'PHP'
                <?php
                self::assertSame(<<<TEXT
                    body
                    TEXT, $value, 'Message.');
                PHP,
                <<<'PHP'
                <?php
                self::assertSame(
                    <<<TEXT
                    body
                    TEXT,
                    $value,
                    'Message.',
                );
                PHP,
            ],
            'instance call' => [
                <<<'PHP'
                <?php
                $this->assertSame('a', $value, 'Message.');
                PHP,
                <<<'PHP'
                <?php
                $this->assertSame(
                    'a',
                    $value,
                    'Message.',
                );
                PHP,
            ],
            'name in another case' => [
                <<<'PHP'
                <?php
                SELF::AssertTrue($value, 'Message.');
                PHP,
                <<<'PHP'
                <?php
                SELF::AssertTrue(
                    $value,
                    'Message.',
                );
                PHP,
            ],
            'nested arguments' => [
                <<<'PHP'
                <?php
                self::assertSame(['a' => 1, 'b' => [2, 3]], $this->build(['a' => 1], static fn(int $v): int => $v), 'Message.');
                PHP,
                <<<'PHP'
                <?php
                self::assertSame(
                    ['a' => 1, 'b' => [2, 3]],
                    $this->build(['a' => 1], static fn(int $v): int => $v),
                    'Message.',
                );
                PHP,
            ],
            'partly multiline' => [
                <<<'PHP'
                <?php
                self::assertSame(1, $value,
                    'Message.');
                PHP,
                <<<'PHP'
                <?php
                self::assertSame(
                    1,
                    $value,
                    'Message.',
                );
                PHP,
            ],
            'space after the parenthesis' => [
                <<<'PHP'
                <?php
                self::assertSame( 1, $value );
                PHP,
                <<<'PHP'
                <?php
                self::assertSame(
                    1,
                    $value,
                );
                PHP,
            ],
            'static call' => [
                <<<'PHP'
                <?php
                static::assertCount(1, $items, 'Message.');
                PHP,
                <<<'PHP'
                <?php
                static::assertCount(
                    1,
                    $items,
                    'Message.',
                );
                PHP,
            ],
            'three arguments' => [
                <<<'PHP'
                <?php
                self::assertStringNotContainsString('site%2Fdetail', $documented, 'No link must use the action.');
                PHP,
                <<<'PHP'
                <?php
                self::assertStringNotContainsString(
                    'site%2Fdetail',
                    $documented,
                    'No link must use the action.',
                );
                PHP,
            ],
            'two arguments' => [
                <<<'PHP'
                <?php
                self::assertTrue($value, 'Message.');
                PHP,
                <<<'PHP'
                <?php
                self::assertTrue(
                    $value,
                    'Message.',
                );
                PHP,
            ],
            'without the last comma' => [
                <<<'PHP'
                <?php
                self::assertSame(
                    1,
                    $value
                );
                PHP,
                <<<'PHP'
                <?php
                self::assertSame(
                    1,
                    $value,
                );
                PHP,
            ],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function untouched(): array
    {
        return [
            'already multiline' => [
                <<<'PHP'
                <?php
                self::assertSame(
                    1,
                    $value,
                    'Message.',
                );
                PHP,
            ],
            'assertion of another class' => [
                <<<'PHP'
                <?php
                Assert::assertSame(1, $value, 'Message.');
                PHP,
            ],
            'assertion of another object' => [
                <<<'PHP'
                <?php
                $this->helper->assertSame(1, $value, 'Message.');
                PHP,
            ],
            'assertion of another variable' => [
                <<<'PHP'
                <?php
                $case->assertSame(1, $value, 'Message.');
                PHP,
            ],
            'constant named as an assertion' => [
                <<<'PHP'
                <?php
                $mode = self::ASSERT_STRICT;
                PHP,
            ],
            'first-class callable' => [
                <<<'PHP'
                <?php
                $assert = self::assertSame(...);
                PHP,
            ],
            'function named as an assertion' => [
                <<<'PHP'
                <?php
                assertSame(1, $value, 'Message.');
                PHP,
            ],
            'method that is not an assertion' => [
                <<<'PHP'
                <?php
                self::markTestIncomplete('Message.', $value);
                PHP,
            ],
            'native assert' => [
                <<<'PHP'
                <?php
                assert($value !== '', 'Message.');
                PHP,
            ],
            'no arguments' => [
                <<<'PHP'
                <?php
                self::assertPreConditions();
                PHP,
            ],
            'one argument' => [
                <<<'PHP'
                <?php
                self::assertTrue($value);
                PHP,
            ],
            'spread argument' => [
                <<<'PHP'
                <?php
                self::assertSame(...$arguments);
                PHP,
            ],
        ];
    }
}
