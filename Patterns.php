<?php

declare(strict_types=1);

namespace GameOfLife;

final class Patterns
{
    // moves diagonally by 1 every 4 generations
    public const GLIDER = [
        [0, 1],
        [1, 2],
        [2, 0],
        [2, 1],
        [2, 2],
    ];

    /** @param array<int, array{0:int,1:int}> $pattern */
    public static function place(GridInterface $grid, array $pattern, int $topRow, int $leftCol): void
    {
        foreach ($pattern as [$rowOffset, $colOffset]) {
            $grid->setAlive($topRow + $rowOffset, $leftCol + $colOffset, true);
        }
    }

    /** @param array<int, array{0:int,1:int}> $pattern */
    public static function placeCentered(GridInterface $grid, array $pattern): void
    {
        $patternRows = max(array_column($pattern, 0)) + 1;
        $patternCols = max(array_column($pattern, 1)) + 1;

        $topRow = intdiv($grid->rows() - $patternRows, 2);
        $leftCol = intdiv($grid->cols() - $patternCols, 2);

        self::place($grid, $pattern, $topRow, $leftCol);
    }
}
