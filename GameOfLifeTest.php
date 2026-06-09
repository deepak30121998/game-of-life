<?php

declare(strict_types=1);

require_once __DIR__ . '/GridInterface.php';
require_once __DIR__ . '/RendererInterface.php';
require_once __DIR__ . '/Grid.php';
require_once __DIR__ . '/GameOfLife.php';
require_once __DIR__ . '/Patterns.php';

use GameOfLife\Grid;
use GameOfLife\GameOfLife;
use GameOfLife\Patterns;

final class TestRunner
{
    private int $passed = 0;
    private int $failed = 0;

    public function assertTrue(string $name, bool $condition): void
    {
        if ($condition) {
            $this->passed++;
            echo "  [PASS] $name" . PHP_EOL;
        } else {
            $this->failed++;
            echo "  [FAIL] $name" . PHP_EOL;
        }
    }

    public function summary(): int
    {
        echo PHP_EOL . "{$this->passed} passed, {$this->failed} failed." . PHP_EOL;

        return $this->failed === 0 ? 0 : 1;
    }
}

/** @param string[] $map */
function gridFromMap(array $map): Grid
{
    $rows = count($map);
    $cols = strlen($map[0]);
    $grid = new Grid($rows, $cols);

    foreach ($map as $r => $line) {
        for ($c = 0, $len = strlen($line); $c < $len; $c++) {
            if ($line[$c] === 'X' || $line[$c] === '*') {
                $grid->setAlive($r, $c, true);
            }
        }
    }

    return $grid;
}

/** @return string[] sorted "row,col" strings for easy comparison */
function liveCells(Grid $grid): array
{
    $cells = [];

    for ($r = 0; $r < $grid->rows(); $r++) {
        for ($c = 0; $c < $grid->cols(); $c++) {
            if ($grid->isAlive($r, $c)) {
                $cells[] = "$r,$c";
            }
        }
    }

    sort($cells);

    return $cells;
}

$t = new TestRunner();

// block (2x2 square) — still life
$game = new GameOfLife(gridFromMap([
    '....',
    '.XX.',
    '.XX.',
    '....',
]));
$before = liveCells($game->grid());
$game->tick();
$t->assertTrue('Block still life is stable', liveCells($game->grid()) === $before);

// blinker — period 2 oscillator
$game = new GameOfLife(gridFromMap([
    '.....',
    '.....',
    '.XXX.',
    '.....',
    '.....',
]));
$horizontal = liveCells($game->grid());

$game->tick();
$expectedVertical = ['1,2', '2,2', '3,2'];
sort($expectedVertical);
$t->assertTrue('Blinker rotates to vertical', liveCells($game->grid()) === $expectedVertical);

$game->tick();
$t->assertTrue('Blinker returns to horizontal (period 2)', liveCells($game->grid()) === $horizontal);

// glider
$grid = new Grid(20, 20);
Patterns::place($grid, Patterns::GLIDER, 5, 5);
$game = new GameOfLife($grid);
$start = liveCells($game->grid());

for ($i = 0; $i < 4; $i++) {
    $game->tick();
}

$shifted = array_map(static function (string $cell): string {
    [$r, $c] = array_map('intval', explode(',', $cell));
    return ($r + 1) . ',' . ($c + 1);
}, $start);
sort($shifted);
$t->assertTrue('Glider translates by (1,1) every 4 generations', liveCells($game->grid()) === $shifted);

// lone cell dies
$game = new GameOfLife(gridFromMap([
    '...',
    '.X.',
    '...',
]));
$game->tick();
$t->assertTrue('Single cell dies (underpopulation)', $game->grid()->liveCellCount() === 0);

exit($t->summary());
