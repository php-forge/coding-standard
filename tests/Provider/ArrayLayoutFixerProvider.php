<?php

declare(strict_types=1);

namespace PHPForge\CodingStandard\Tests\Provider;

/**
 * Data provider for {@see \PHPForge\CodingStandard\Tests\Fixer\ArrayLayoutFixerTest} test cases.
 *
 * Provides representative input/output pairs for the layout of arrays.
 */
final class ArrayLayoutFixerProvider
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function fixed(): array
    {
        return [
            'after another statement' => [
                <<<'PHP'
                <?php
                f();
                $a = [1, 2];
                PHP,
                <<<'PHP'
                <?php
                f();
                $a = [
                    1,
                    2,
                ];
                PHP,
            ],
            'argument after a call' => [
                <<<'PHP'
                <?php
                $a = f(g(1), [1, 2]);
                PHP,
                <<<'PHP'
                <?php
                $a = f(
                    g(1),
                    [
                        1,
                        2,
                    ],
                );
                PHP,
            ],
            'argument after a space' => [
                <<<'PHP'
                <?php
                $a = build( ['x' => 1, 'y' => 2]);
                PHP,
                <<<'PHP'
                <?php
                $a = build(
                    [
                        'x' => 1,
                        'y' => 2,
                    ],
                );
                PHP,
            ],
            'argument of a call' => [
                <<<'PHP'
                <?php
                $a = build(['x' => 1, 'y' => 2], ['z' => 3]);
                PHP,
                <<<'PHP'
                <?php
                $a = build(
                    [
                        'x' => 1,
                        'y' => 2,
                    ],
                    ['z' => 3],
                );
                PHP,
            ],
            'argument of a constructor' => [
                <<<'PHP'
                <?php
                $a = new Item('Home', ['x' => 1, 'y' => 2]);
                PHP,
                <<<'PHP'
                <?php
                $a = new Item(
                    'Home',
                    [
                        'x' => 1,
                        'y' => 2,
                    ],
                );
                PHP,
            ],
            'argument of a dynamic function call' => [
                <<<'PHP'
                <?php
                $a = ${$name}([1, 2], 3);
                PHP,
                <<<'PHP'
                <?php
                $a = ${$name}(
                    [
                        1,
                        2,
                    ],
                    3,
                );
                PHP,
            ],
            'argument of a dynamic method call' => [
                <<<'PHP'
                <?php
                $a = $this->{$method}([1, 2], 3);
                PHP,
                <<<'PHP'
                <?php
                $a = $this->{$method}(
                    [
                        1,
                        2,
                    ],
                    3,
                );
                PHP,
            ],
            'argument of a method call' => [
                <<<'PHP'
                <?php
                $a = $this->owner->render('view', ['x' => 1, 'y' => 2], true);
                PHP,
                <<<'PHP'
                <?php
                $a = $this->owner->render(
                    'view',
                    [
                        'x' => 1,
                        'y' => 2,
                    ],
                    true,
                );
                PHP,
            ],
            'argument of a nested call' => [
                <<<'PHP'
                <?php
                $a = outer(inner(['x' => 1, 'y' => 2]), 3);
                PHP,
                <<<'PHP'
                <?php
                $a = outer(
                    inner(
                        [
                            'x' => 1,
                            'y' => 2,
                        ],
                    ),
                    3,
                );
                PHP,
            ],
            'argument of a static call' => [
                <<<'PHP'
                <?php
                $a = Html::tag('div', '', ['class' => 'a', 'id' => 'b']);
                PHP,
                <<<'PHP'
                <?php
                $a = Html::tag(
                    'div',
                    '',
                    [
                        'class' => 'a',
                        'id' => 'b',
                    ],
                );
                PHP,
            ],
            'array on the first line' => [
                <<<'PHP'
                <?php $a = [
                    1,
                ];
                PHP,
                <<<'PHP'
                <?php $a = [1];
                PHP,
            ],
            'attribute of a method' => [
                <<<'PHP'
                <?php
                final class A
                {
                    #[DataProvider('items')]
                    #[TestWith(['a', 'b'])]
                    public function f(): void
                    {
                        $a = ['x', 'y'];
                    }
                }
                PHP,
                <<<'PHP'
                <?php
                final class A
                {
                    #[DataProvider('items')]
                    #[TestWith(['a', 'b'])]
                    public function f(): void
                    {
                        $a = [
                            'x',
                            'y',
                        ];
                    }
                }
                PHP,
            ],
            'block comment after the comma' => [
                <<<'PHP'
                <?php
                $a = [1,/* note */ 2];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    1,/* note */
                    2,
                ];
                PHP,
            ],
            'block comment between elements' => [
                <<<'PHP'
                <?php
                $a = [1, /* note */ 2];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    1, /* note */
                    2,
                ];
                PHP,
            ],
            'call already on several lines' => [
                <<<'PHP'
                <?php
                $a = build(
                    ['x' => 1, 'y' => 2],
                );
                PHP,
                <<<'PHP'
                <?php
                $a = build(
                    [
                        'x' => 1,
                        'y' => 2,
                    ],
                );
                PHP,
            ],
            'closure as a value' => [
                <<<'PHP'
                <?php
                $a = ['x' => static fn(): int => 1, 'y' => static function (): array {
                    return [1, 2];
                }];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    'x' => static fn(): int => 1,
                    'y' => static function (): array {
                        return [
                            1,
                            2,
                        ];
                    },
                ];
                PHP,
            ],
            'default value of a parameter' => [
                <<<'PHP'
                <?php
                $a = static fn(array $items = ['x', 'y']): array => $items;
                PHP,
                <<<'PHP'
                <?php
                $a = static fn(
                    array $items = [
                        'x',
                        'y',
                    ],
                ): array => $items;
                PHP,
            ],
            'grouping parentheses' => [
                <<<'PHP'
                <?php
                $a = ($b + ['x' => 1, 'y' => 2]);
                PHP,
                <<<'PHP'
                <?php
                $a = ($b + [
                    'x' => 1,
                    'y' => 2,
                ]);
                PHP,
            ],
            'inner call already on several lines' => [
                <<<'PHP'
                <?php
                $a = outer(inner(
                    [1, 2],
                ), 3);
                PHP,
                <<<'PHP'
                <?php
                $a = outer(
                    inner(
                        [
                            1,
                            2,
                        ],
                    ),
                    3,
                );
                PHP,
            ],
            'keyed with two elements' => [
                <<<'PHP'
                <?php
                $a = ['x' => 1, 'y' => 2];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    'x' => 1,
                    'y' => 2,
                ];
                PHP,
            ],
            'list with two elements' => [
                <<<'PHP'
                <?php
                $a = [1, 2];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    1,
                    2,
                ];
                PHP,
            ],
            'loop with a body' => [
                <<<'PHP'
                <?php
                foreach ($items as $item) {
                    $a = ['x', 'y'];
                }
                PHP,
                <<<'PHP'
                <?php
                foreach ($items as $item) {
                    $a = [
                        'x',
                        'y',
                    ];
                }
                PHP,
            ],
            'match arm' => [
                <<<'PHP'
                <?php
                $a = match ($b) {
                    1 => ['x', 'y'],
                    default => ['z'],
                };
                PHP,
                <<<'PHP'
                <?php
                $a = match ($b) {
                    1 => [
                        'x',
                        'y',
                    ],
                    default => ['z'],
                };
                PHP,
            ],
            'named argument' => [
                <<<'PHP'
                <?php
                $a = build(items: ['x', 'y']);
                PHP,
                <<<'PHP'
                <?php
                $a = build(
                    items: [
                        'x',
                        'y',
                    ],
                );
                PHP,
            ],
            'nested arrays' => [
                <<<'PHP'
                <?php
                $a = ['a' => ['x' => 1, 'y' => 2], 'b' => ['z' => 3]];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    'a' => [
                        'x' => 1,
                        'y' => 2,
                    ],
                    'b' => ['z' => 3],
                ];
                PHP,
            ],
            'null coalescing operand' => [
                <<<'PHP'
                <?php
                $a = $b ?? ['x', 'y'];
                PHP,
                <<<'PHP'
                <?php
                $a = $b ?? [
                    'x',
                    'y',
                ];
                PHP,
            ],
            'one element in nested arrays' => [
                <<<'PHP'
                <?php
                $a = ['assetManager' => ['bundles' => [GridAsset::class => ['js' => [['grid.js', 'async' => true]]]]]];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    'assetManager' => [
                        'bundles' => [
                            GridAsset::class => [
                                'js' => [
                                    [
                                        'grid.js',
                                        'async' => true,
                                    ],
                                ],
                            ],
                        ],
                    ],
                ];
                PHP,
            ],
            'one element of several lines as an argument' => [
                <<<'PHP'
                <?php
                $a = build([[1, 2]], 3);
                PHP,
                <<<'PHP'
                <?php
                $a = build(
                    [
                        [
                            1,
                            2,
                        ],
                    ],
                    3,
                );
                PHP,
            ],
            'one element on several lines' => [
                <<<'PHP'
                <?php
                $a = [
                    'x' => 1,
                ];
                PHP,
                <<<'PHP'
                <?php
                $a = ['x' => 1];
                PHP,
            ],
            'one element with a closure' => [
                <<<'PHP'
                <?php
                $a = ['x' => static function (): int {
                    return 1;
                }];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    'x' => static function (): int {
                        return 1;
                    },
                ];
                PHP,
            ],
            'one element with a space before the comma' => [
                <<<'PHP'
                <?php
                $a = [
                    'x' => 1 ,
                ];
                $b = 1;
                PHP,
                <<<'PHP'
                <?php
                $a = ['x' => 1];
                $b = 1;
                PHP,
            ],
            'one element without the last comma' => [
                <<<'PHP'
                <?php
                $a = [
                    'x' => 1
                ];
                PHP,
                <<<'PHP'
                <?php
                $a = ['x' => 1];
                PHP,
            ],
            'one list element on several lines' => [
                <<<'PHP'
                <?php
                $a = [
                    Foo::class,
                ];
                PHP,
                <<<'PHP'
                <?php
                $a = [Foo::class];
                PHP,
            ],
            'only argument of a call' => [
                <<<'PHP'
                <?php
                $a = build(['x' => 1, 'y' => 2]);
                PHP,
                <<<'PHP'
                <?php
                $a = build(
                    [
                        'x' => 1,
                        'y' => 2,
                    ],
                );
                PHP,
            ],
            'partly multiline' => [
                <<<'PHP'
                <?php
                $a = ['x' => 1,
                    'y' => 2];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    'x' => 1,
                    'y' => 2,
                ];
                PHP,
            ],
            'return statement' => [
                <<<'PHP'
                <?php
                return ['x' => 1, 'y' => 2];
                PHP,
                <<<'PHP'
                <?php
                return [
                    'x' => 1,
                    'y' => 2,
                ];
                PHP,
            ],
            'spread element' => [
                <<<'PHP'
                <?php
                $a = [...$b, 'y' => 2];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    ...$b,
                    'y' => 2,
                ];
                PHP,
            ],
            'ternary branches with a spread' => [
                <<<'PHP'
                <?php
                $a = [...($first ? [$b, $c] : [$c, $b]), 1];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    ...($first ? [$b, $c] : [$c, $b]),
                    1,
                ];
                PHP,
            ],
            'without the last comma' => [
                <<<'PHP'
                <?php
                $a = [
                    'x' => 1,
                    'y' => 2
                ];
                PHP,
                <<<'PHP'
                <?php
                $a = [
                    'x' => 1,
                    'y' => 2,
                ];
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
            'access by index' => [
                <<<'PHP'
                <?php
                $a = $b['x']['y'];
                PHP,
            ],
            'attribute argument' => [
                <<<'PHP'
                <?php
                #[TestWith(['a', 'b'])]
                function f(): void {}
                PHP,
            ],
            'attribute on several lines' => [
                <<<'PHP'
                <?php
                #[TestWith(
                    [
                        'a',
                    ],
                )]
                function f(): void {}
                PHP,
            ],
            'attribute with nested arrays' => [
                <<<'PHP'
                <?php
                #[TestWith(['[3,\"x\"]', [3, 'x']])]
                function f(): void {}
                PHP,
            ],
            'comment after an element' => [
                <<<'PHP'
                <?php
                $a = [
                    'x' => 1, // first
                    'y' => 2,
                ];
                PHP,
            ],
            'condition of a loop' => [
                <<<'PHP'
                <?php
                foreach (['x', 'y'] as $item) {
                    echo $item;
                }
                PHP,
            ],
            'condition with a call' => [
                <<<'PHP'
                <?php
                if (in_array($a, ['x', 'y'], true)) {
                    echo 1;
                }
                PHP,
            ],
            'destructuring' => [
                <<<'PHP'
                <?php
                [$a, $b] = $c;
                ['x' => $a, 'y' => $b] = $c;
                PHP,
            ],
            'empty array' => [
                <<<'PHP'
                <?php
                $a = [];
                PHP,
            ],
            'empty array on several lines' => [
                <<<'PHP'
                <?php
                $a = [
                ];
                PHP,
            ],
            'long array syntax' => [
                <<<'PHP'
                <?php
                $a = array('x' => 1, 'y' => 2);
                PHP,
            ],
            'loop on several lines' => [
                <<<'PHP'
                <?php
                foreach ([
                    'x',
                ] as $item) {
                    echo $item;
                }
                PHP,
            ],
            'loop over a call' => [
                <<<'PHP'
                <?php
                foreach (array_merge(['x', 'y'], $b) as $item) {
                    echo $item;
                }
                PHP,
            ],
            'match subject' => [
                <<<'PHP'
                <?php
                $a = match (['x', 'y']) {
                    default => 1,
                };
                PHP,
            ],
            'one element' => [
                <<<'PHP'
                <?php
                $a = ['x' => 1];
                PHP,
            ],
            'one element over the line length' => [
                <<<'PHP'
                <?php
                $a = [
                    'a-very-long-key-that-takes-space' => 'a value that is long enough to push the joined line over the limit of the rule',
                ];
                PHP,
            ],
            'one element over the line length on one line' => [
                <<<'PHP'
                <?php
                $a = ['a-very-long-key-that-takes-space' => 'a value that is long enough to push the joined line over the limit of the rule!!'];
                PHP,
            ],
            'one element with a comment' => [
                <<<'PHP'
                <?php
                $a = [
                    // first
                    'x' => 1,
                ];
                PHP,
            ],
            'one element with a value of several lines' => [
                <<<'PHP'
                <?php
                $a = [
                    'x' => [
                        1,
                        2,
                    ],
                ];
                PHP,
            ],
            'short ternary branch' => [
                <<<'PHP'
                <?php
                $a = $b ?: ['x', 'y'];
                PHP,
            ],
            'ternary branch on several lines' => [
                <<<'PHP'
                <?php
                $a = $first ? [
                    'x',
                ] : [];
                PHP,
            ],
            'ternary branch with a nested array' => [
                <<<'PHP'
                <?php
                $a = $first ? [['x', 'y'], 'z'] : [];
                PHP,
            ],
            'ternary branches' => [
                <<<'PHP'
                <?php
                $a = $first ? [$b, $c] : [$c, $b];
                PHP,
            ],
            'while condition' => [
                <<<'PHP'
                <?php
                while ($a !== ['x', 'y']) {
                    $a = next($b);
                }
                PHP,
            ],
        ];
    }
}
